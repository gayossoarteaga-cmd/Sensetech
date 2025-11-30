<?php

namespace App\Http\Controllers\Estudiante;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Curso;
use App\Models\SolicitudCurso;
use Illuminate\Http\Request;

class CursoDisponibleController extends Controller
{
    // Mostrar los cursos que el estudiante puede solicitar
    public function index(Request $request)
{
    $busqueda = $request->input('busqueda');

    $cursos = Curso::whereDoesntHave('solicitudes', function ($query) {
            $query->where('estudiante_id', Auth::id())
                  ->whereIn('estado', ['pendiente', 'aceptado']);
        })
        ->when($busqueda, function ($query, $busqueda) {
            return $query->where('nombre_curso', 'like', '%' . $busqueda . '%');
        })
        ->get();

    return view('solicitudes_cursos.solicitud_cursos', compact('cursos', 'busqueda'));
}


    // Método para crear la solicitud cuando el estudiante da click en "Solicitar"
    public function solicitar($cursoId)
    {
        $userId = Auth::id();

        // Verificar si ya hay una solicitud pendiente o aceptada para ese curso
        $existe = SolicitudCurso::where('curso_id', $cursoId)
            ->where('estudiante_id', $userId)
            ->whereIn('estado', ['pendiente', 'aceptado'])
            ->exists();

        if ($existe) {
            return back()->with('mensaje_error', 'Ya has solicitado o estás inscrito en este curso.');
        }

        // Crear la solicitud con estado 'pendiente'
        SolicitudCurso::create([
            'curso_id' => $cursoId,
            'estudiante_id' => $userId,
            'estado' => 'pendiente',
        ]);

        return back()->with('mensaje_exito', 'Solicitud enviada correctamente.');
    }
}

