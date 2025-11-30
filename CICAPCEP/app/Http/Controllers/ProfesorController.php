<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Inscripcion;
use App\Models\User; // Asegúrate de importar el modelo User

use App\Models\SolicitudCurso;

class ProfesorController extends Controller
{
    public function index()
    {
        return view('profesor.inicioProfesor');
    }

    public function info()
    {
        $user = Auth::user();
        $usuario = $user->profesor;
        return view('info_usuario', compact('usuario', 'user'));
    }

  
    


public function solicitudesAceptadas()
{
    $solicitudes = SolicitudCurso::with(['estudiante', 'curso'])
                    ->where('estado', 'aceptado')
                    ->get();

    return view('profesor.solicitudes', compact('solicitudes'));
}



}

