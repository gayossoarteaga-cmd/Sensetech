<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EdicionCurso;
use App\Models\Estudiante;
use App\Models\Profesor;
use App\Models\Curso;
use App\Models\Inscripcion;
use Illuminate\Support\Facades\Auth;

class InscripcionController extends Controller
{
    public function create($id_estudiante)
    {
        $estudiante = Estudiante::findOrFail($id_estudiante);
        $cursos = Curso::all();
        return view('inscripciones.nueva_inscripcion', compact('estudiante', 'cursos'));
    }

    // Obtener las ediciones según el curso seleccionado (para el combo dinámico)
    public function getEdiciones($idCurso)
    {
        // Filtrar ediciones por el curso seleccionado
        $ediciones = EdicionCurso::where('id_curso', $idCurso)->get();

        return response()->json($ediciones);
    }

    public function storeSinP(Request $request)
    {
        // Validar los datos entrantes con nombres correctos de tablas
        $request->validate([
            'id_estudiante' => 'required|exists:estudiante,id_estudiante',   // plural
            'id_curso' => 'required|exists:cursos,id_curso',                   // plural
            'id_edicion_curso' => 'required|exists:edicion_curso,id_edicion_curso',
        ]);

        // Crear la inscripción
        $inscripcion = new Inscripcion();
        $inscripcion->id_estudiante = $request->id_estudiante;
        $inscripcion->id_edicion_curso = $request->id_edicion_curso;
        $inscripcion->save();

        // Redirigir con mensaje de éxito
        return redirect()->route('admin.estudiantes.index')->with('success', 'Inscripción guardada con éxito');
    }
    
    public function store(Request $request)
    {
        $user = Auth::user();

        // Validar los datos entrantes con nombres correctos de tablas
        $request->validate([
            'id_estudiante' => 'required|exists:estudiante,id_estudiante',   // plural
            'id_curso' => 'required|exists:cursos,id_curso',                   // plural
            'id_edicion_curso' => 'required|exists:edicion_curso,id_edicion_curso',
        ]);

        // Buscar el profesor relacionado con el usuario logueado
        $profesor = $user->profesor;

        if (!$profesor) {
            return redirect()->back()->with('error', 'Este usuario no está asociado a ningún profesor.');
        }

        // Crear la inscripción asignando id_profesor
        $inscripcion = new Inscripcion();
        $inscripcion->id_estudiante = $request->id_estudiante;
        $inscripcion->id_profesor = $profesor->id_profesor;
        $inscripcion->id_edicion_curso = $request->id_edicion_curso;
        $inscripcion->save();

        // Redirigir con mensaje de éxito
        return redirect()->route('admin.estudiantes.index')->with('success', 'Inscripción guardada con éxito');
    }
    public function verEstudiantesAceptados()
{
    $profesor = Auth::user()->profesor;

    if (!$profesor) {
        return redirect()->back()->with('error', 'Este usuario no está asociado a ningún profesor.');
    }

    // Traer las inscripciones con estado 'aceptado' del profesor actual
    $inscripcionesAceptadas = Inscripcion::where('id_profesor', $profesor->id_profesor)
        ->where('estado', 'aceptado') // Asegúrate de que el campo 'estado' exista
        ->with(['estudiante', 'edicionCurso']) // Relación en el modelo
        ->get();

    return view('inscripciones.estudiantes_aceptados', compact('inscripcionesAceptadas'));
}
public function solicitudesAceptadasProfesor()
{
    $profesor = auth()->user()->profesor;

    if (!$profesor) {
        abort(403, 'Acceso no autorizado.');
    }

    // Traer solicitudes que el admin ya aceptó, que aún no tienen profesor asignado
    $solicitudes = \App\Models\Inscripcion::whereNull('id_profesor')
        ->where('estado', 'aceptado')
        ->with(['estudiante', 'curso'])
        ->get();

    return view('inscripciones.solicitudes_para_profesor', compact('solicitudes'));
}
public function inscribirEstudiante($id)
{
    $profesor = auth()->user()->profesor;

    if (!$profesor) {
        abort(403, 'Acceso no autorizado.');
    }

    $inscripcion = \App\Models\Inscripcion::findOrFail($id);

    // Validar que la inscripción está aceptada y sin profesor
    if ($inscripcion->estado !== 'aceptado' || $inscripcion->id_profesor !== null) {
        return redirect()->back()->with('error', 'Esta solicitud no puede ser inscrita.');
    }

    // Asignar el profesor y cambiar estado a 'inscrito'
    $inscripcion->id_profesor = $profesor->id_profesor; // o id según tabla profesor
    $inscripcion->estado = 'inscrito'; // o el estado que uses
    $inscripcion->save();

   return redirect()->route('profesor.solicitudesAceptadas')->with('mensaje', 'Estudiante inscrito correctamente.');

}



}
