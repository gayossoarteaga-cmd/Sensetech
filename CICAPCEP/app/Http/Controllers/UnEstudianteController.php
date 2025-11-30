<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Inscripcion;
use App\Models\EvaluacionEstudiante;
use App\Models\Evaluacion;
use Illuminate\Support\Facades\DB;

class UnEstudianteController extends Controller
{
    public function index($id_usuario)
    {
        // Buscar al usuario (estudiante)
        $usuario = User::with('estudiante')->findOrFail($id_usuario);

        // Verificamos si el usuario tiene relación con estudiante
        if (!$usuario->estudiante) {
            abort(404, 'Este usuario no tiene datos de estudiante');
        }

        // Obtenemos el id_estudiante desde la relación
        $id_estudiante = $usuario->estudiante->id_estudiante;

        // Inscripciones con cursos y ediciones
        $cursos = Inscripcion::with(['edicionCurso.curso'])
                    ->where('id_estudiante', $id_estudiante)
                    ->get();

        // Evaluaciones
        $evaluaciones = EvaluacionEstudiante::with('evaluacion')
            ->where('id_estudiante', $id_estudiante)
            ->get();

        // Retornamos a la vista el usuario (con relación estudiante), cursos y evaluaciones
        return view('estudiantes.estudiante', [
            'estudiante' => $usuario, // contiene también la relación estudiante
            'cursos' => $cursos,
            'evaluaciones' => $evaluaciones,
        ]);
    }


    public function obtenerDescargas($id_estudiante)
    {
        // Documentos de cursos (inscripciones)
        $documentosCurso = Inscripcion::with([
            'edicionCurso.curso',
            'documentos'
        ])
        ->where('id_estudiante', $id_estudiante)
        ->get()
        ->flatMap(function ($inscripcion) {
            return $inscripcion->documentos->map(function ($documento) use ($inscripcion) {
                return [
                    'nombre_curso' => $inscripcion->edicionCurso->curso->nombre_curso,
                    'edicion' => $inscripcion->edicionCurso->fecha_inicio . ' - ' . $inscripcion->edicionCurso->fecha_fin,
                    'nombre_archivo' => $documento->nombre_archivo,
                    'tipo' => $documento->tipo_documento,
                    'fecha_subida' => $documento->created_at,
                    'ultima_descarga' => $documento->ultima_descarga,
                    'estado' => $documento->estado,
                ];
            });
        });

        // Documentos de evaluaciones
        $documentosEvaluacion = EvaluacionEstudiante::with([
            'evaluacion',
            'documentos'
        ])
        ->where('id_estudiante', $id_estudiante)
        ->get()
        ->flatMap(function ($eval) {
            return $eval->documentos->map(function ($documento) use ($eval) {
                return [
                    'fecha_realizada' => $eval->fecha_realizada,
                    'nombre_evaluacion' => $eval->evaluacion->nombre_evaluacion,
                    'nombre_archivo' => $documento->nombre_archivo,
                    'tipo' => $documento->tipo_documento,
                    'fecha_subida' => $documento->created_at,
                    'ultima_descarga' => $documento->ultima_descarga,
                    'estado' => $documento->estado,
                ];
            });
        });

        return view('documentos.documentos', compact('documentosCurso', 'documentosEvaluacion'));
    }

}
