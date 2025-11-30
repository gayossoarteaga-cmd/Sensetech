<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//no olvides agregar tu modelo
use App\Models\User;

class VerEstudiantesController extends Controller
{
    public function index()
    {
        $estudiantes = User::where('rol', 'estudiante')->get();
        return view('estudiantes.estudiantes', compact('estudiantes'));
        
    }
    
    
    
}
