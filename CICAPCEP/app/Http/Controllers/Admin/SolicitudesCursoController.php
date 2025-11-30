<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SolicitudCurso;
use Illuminate\Http\Request;
use App\Models\Inscripcion;

use App\Models\Estudiante;

class SolicitudesCursoController extends Controller
{
    // Mostrar la lista de solicitudes con filtro por nombre de estudiante
    public function index(Request $request)
{
    $busqueda = $request->input('busqueda');

    // Obtén todas las solicitudes aceptadas con relaciones
    $solicitudes = SolicitudCurso::with('estudiante', 'curso')
        ->where('estado', 'aceptado')
        ->when($busqueda, function ($query, $busqueda) {
            $query->whereHas('estudiante', function ($q) use ($busqueda) {
                $q->where('name', 'like', '%' . $busqueda . '%');
            });
        })
        ->get()
        ->filter(function ($solicitud) {
            // Filtra las que NO están inscritas aún
            return !Inscripcion::where('id_estudiante', $solicitud->estudiante_id)
                ->whereHas('edicionCurso', function ($query) use ($solicitud) {
                    $query->where('id_curso', $solicitud->curso_id);
                })
                ->exists();
        });

    return view('admin.solicitudes_admin', compact('solicitudes', 'busqueda'));
}


    // Aceptar una solicitud
    public function aceptar($id)
    {
        $solicitud = SolicitudCurso::findOrFail($id);
        $solicitud->estado = 'aceptado';
        $solicitud->save();

        return back()->with('mensaje', 'Solicitud aceptada.');
    }

    // Rechazar una solicitud
    public function rechazar($id)
    {
        $solicitud = SolicitudCurso::findOrFail($id);
        $solicitud->estado = 'rechazado';
        $solicitud->save();

        return back()->with('mensaje', 'Solicitud rechazada.');
    }
   

public function inscribir($id)
{
    $solicitud = SolicitudCurso::with('curso')->findOrFail($id);

    // Evitar duplicados
    $yaInscrito = Inscripcion::where('id_estudiante', $solicitud->estudiante_id)
        ->whereHas('edicionCurso', function ($query) use ($solicitud) {
            $query->where('curso_id', $solicitud->curso_id);
        })->exists();

    if (!$yaInscrito) {
        Inscripcion::create([
            'id_estudiante' => $solicitud->estudiante_id,
            'id_profesor' => null, // o el ID real si ya lo tienes
            'id_edicion_curso' => null, // o el ID real si ya lo tienes
        ]);
    }

    return response()->json(['success' => true]);
}

}
