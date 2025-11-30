<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Inscripcion;
use App\Models\SolicitudCurso;

class EstudianteController extends Controller
{
    public function index()
    {
        return view('estudiante.inicioEstudiante'); // Vista para el dashboard del estudiante
    }

    public function mostrarCursosYEvaluaciones()
    {
        $user = Auth::user();

        if ($user->estudiante) {
            $id_estudiante = $user->estudiante->id_estudiante;
            $inscripciones = $user->estudiante->inscripciones()->with('edicionCurso.curso')->get();
            $evaluaciones = $user->estudiante->evaluaciones;

            return view('estudiante.inicioEstudiante', compact('inscripciones', 'evaluaciones'));
        } else {
            return redirect()->route('home')->with('error', 'El usuario no está asociado a un estudiante.');
        }
    }

    public function docuCursos()
    {
        return view('estudiante.cursos_doc');
    }

    public function info()
    {
        $user = Auth::user();
        $usuario = $user->estudiante;
        return view('info_usuario', compact('usuario', 'user'));
    }

    public function misCursos()
    {
        $user = Auth::user();

        if (!$user->estudiante) {
            return redirect()->route('home')->with('error', 'El usuario no tiene un estudiante asociado.');
        }

        $id_usuario = $user->id; // id del usuario en tabla users
        $id_estudiante = $user->estudiante->id_estudiante; // id en tabla estudiantes

        $inscripciones = Inscripcion::with(['edicionCurso.curso.foto.archivo'])
            ->where('id_estudiante', $id_estudiante)
            ->get();

        $solicitudesAceptadas = SolicitudCurso::with('curso.foto.archivo')
            ->where('estudiante_id', $id_usuario)
            ->where('estado', 'aceptado')
            ->get();

        return view('estudiante.mis-cursos', compact('inscripciones', 'solicitudesAceptadas'));
    }
}
