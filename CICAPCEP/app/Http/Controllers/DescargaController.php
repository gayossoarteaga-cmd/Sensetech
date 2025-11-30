<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Documento;

class DescargaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$cursos = Curso::all(); // Esto retorna una colección, no un solo modelo
        //return view('cursos.cursos', compact('cursos'));
        return view('descargas.descargas');
        
    }
    public function cursos(){
        $documentos = Documento::with('archivo', 'documentable.edicionCurso.curso')
        ->where('origen', 'inscripcion')
        ->get();

        // Agrupamos los documentos por edición
        $documentosPorEdicion = $documentos->groupBy(function ($doc) {
            return optional($doc->documentable->edicionCurso)->id_edicion_curso;
        });

    // Armamos los datos para la tabla
    $resumenEdiciones = $documentosPorEdicion->map(function ($grupo) {
        $edicion = optional($grupo->first()->documentable->edicionCurso);
        $curso = optional($edicion->curso);

        return [
            'curso' => $curso->nombre_curso ?? 'Curso no disponible',
            'fecha_inicio' => $edicion->fecha_inicio ?? '-',
            'fecha_fin' => $edicion->fecha_fin ?? '-',
            'total' => $grupo->count(),
            'asignados' => $grupo->where('estado', 0)->count(),
            'descargados' => $grupo->where('estado', 1)->count(),
        ];
    });

    return view('descargas.descargas_cursos', compact('resumenEdiciones'));
    }
    public function evaluaciones()
    {
        $documentos = Documento::with('archivo', 'documentable.evaluacion')
            ->where('origen', 'evaluacion')
            ->get();
    
        // Agrupar por evaluación y fecha_realizada
        $documentosPorEvaluacionYFecha = $documentos->groupBy(function ($doc) {
            $evaluacionId = optional($doc->documentable->evaluacion)->id_evaluacion;
            $fecha = optional($doc->documentable)->fecha_realizada;
            return $evaluacionId . '|' . $fecha; // clave única combinada
        });
    
        $resumenEvaluaciones = $documentosPorEvaluacionYFecha->map(function ($grupo) {
            $documentable = $grupo->first()->documentable;
            $evaluacion = optional($documentable->evaluacion);
    
            return [
                'evaluacion' => $evaluacion->nombre_evaluacion ?? 'Evaluación no disponible',
                'fecha_realizada' => $documentable->fecha_realizada ?? 'Fecha no disponible',
                'total' => $grupo->count(),
                'asignados' => $grupo->where('estado', 0)->count(),
                'descargados' => $grupo->where('estado', 1)->count(),
            ];
        });
    
        return view('descargas.descargas_evaluaciones', compact('resumenEvaluaciones'));
    }
    

    public function createPDF(){

        $documentos = Documento::with('archivo', 'documentable.evaluacion')
        ->where('origen', 'evaluacion')
        ->get();

    // Agrupar por evaluación y fecha_realizada
    $documentosPorEvaluacionYFecha = $documentos->groupBy(function ($doc) {
        $evaluacionId = optional($doc->documentable->evaluacion)->id_evaluacion;
        $fecha = optional($doc->documentable)->fecha_realizada;
        return $evaluacionId . '|' . $fecha; // clave única combinada
    });

    $resumenEvaluaciones = $documentosPorEvaluacionYFecha->map(function ($grupo) {
        $documentable = $grupo->first()->documentable;
        $evaluacion = optional($documentable->evaluacion);

        return [
            'evaluacion' => $evaluacion->nombre_evaluacion ?? 'Evaluación no disponible',
            'fecha_realizada' => $documentable->fecha_realizada ?? 'Fecha no disponible',
            'total' => $grupo->count(),
            'asignados' => $grupo->where('estado', 0)->count(),
            'descargados' => $grupo->where('estado', 1)->count(),
        ];
    });
        $pdf = Pdf::loadView('descargas.pdf_des_evaluaciones', compact('resumenEvaluaciones')); // Cargar la vista en PDF
        return $pdf->stream('descargas.pdf_des_evaluaciones'); // Mostrar el PDF en el navegador
        return $pdf->download('descargas_evaluaciones.pdf'); // Para descargar el archivo
    }
    
    public function createCursoPDF(){
        
        $documentos = Documento::with('archivo', 'documentable.edicionCurso.curso')
        ->where('origen', 'inscripcion')
        ->get();

        // Agrupamos los documentos por edición
        $documentosPorEdicion = $documentos->groupBy(function ($doc) {
            return optional($doc->documentable->edicionCurso)->id_edicion_curso;
        });

    // Armamos los datos para la tabla
    $resumenEdiciones = $documentosPorEdicion->map(function ($grupo) {
        $edicion = optional($grupo->first()->documentable->edicionCurso);
        $curso = optional($edicion->curso);

        return [
            'curso' => $curso->nombre_curso ?? 'Curso no disponible',
            'fecha_inicio' => $edicion->fecha_inicio ?? '-',
            'fecha_fin' => $edicion->fecha_fin ?? '-',
            'total' => $grupo->count(),
            'asignados' => $grupo->where('estado', 0)->count(),
            'descargados' => $grupo->where('estado', 1)->count(),
        ];
    });

        $pdf = Pdf::loadView('descargas.pdf_des_cursos', compact('resumenEdiciones')); // Cargar la vista en PDF
        return $pdf->stream('descargas.pdf_des_cursos'); // Mostrar el PDF en el navegador
        //return $pdf->download('descargas_evaluaciones.pdf'); // Para descargar el archivo
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
