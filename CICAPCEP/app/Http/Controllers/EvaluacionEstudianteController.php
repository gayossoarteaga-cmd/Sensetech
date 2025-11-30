<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Evaluacion;
use App\Models\User;
use App\Models\Estudiante;
use App\Models\EvaluacionEstudiante;
use Illuminate\Support\Facades\Auth;

class EvaluacionEstudianteController extends Controller
{
   
    public function create($id_estudiante)
    {
        $estudiante = Estudiante::findOrFail($id_estudiante);
        $evaluaciones = Evaluacion::all();

        return view('evaluaciones.evaluacion_estudiante', compact('estudiante', 'evaluaciones'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'id_estudiante' => 'required|exists:users,id',
            'id_evaluacion' => 'required|exists:evaluacion,id_evaluacion',
            'fecha_realizada' => 'required|date',
        ]);
        // Buscar el profesor relacionado con el usuario logueado
        $profesor = $user->profesor;

        if (!$profesor) {
            return redirect()->back()->with('error', 'Este usuario no está asociado a ningún profesor.');
        }
        // Crear la inscripción
        $evaluacion=new EvaluacionEstudiante();
        $evaluacion->id_estudiante = $request->id_estudiante;
        $evaluacion->id_profesor = $profesor->id_profesor;
        $evaluacion->id_evaluacion =$request->id_evaluacion;
        $evaluacion->fecha_realizada =$request->fecha_realizada;
        $evaluacion->save();
        return redirect()->route('admin.estudiantes.index')->with('success', 'Evaluación registrada correctamente');
    }

public function misEvaluaciones()
{
    $user = auth()->user();

    // Aquí recuperas las evaluaciones, por ejemplo con una relación 'evaluaciones'
    $evaluaciones = $user->evaluaciones()->with(['foto.archivo'])->get();

    return view('estudiante.mis-evaluaciones', compact('evaluaciones'));
}
public function index()
{
    $evaluaciones = Evaluacion::whereHas('estudiantes', function ($query) {
        $query->where('id', auth()->id());
    })->with('foto.archivo')->get();

    return view('evaluaciones.mis-evaluaciones', compact('evaluaciones'));
}


}
