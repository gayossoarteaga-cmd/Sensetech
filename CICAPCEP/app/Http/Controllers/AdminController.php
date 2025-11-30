<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.inicioAdmin'); // Vista para el dashboard del admin
    }
   public function usuarios(Request $request)
{
    $search = $request->input('search');

    $usuarios = User::when($search, function ($query, $search) {
        return $query->where('name', 'like', '%' . $search . '%');
    })->get();

    return view('admin.usuarios', compact('usuarios'));
}
public function aceptar($id)
{
    $solicitud = SolicitudCurso::findOrFail($id);
    $solicitud->estado = 'aceptado';
    $solicitud->save();

    // Crear o actualizar registro en inscripcion para que profesor pueda verla
    \App\Models\Inscripcion::updateOrCreate(
        [
            'curso_id' => $solicitud->curso_id,
            'estudiante_id' => $solicitud->estudiante_id,
        ],
        [
            'estado' => 'aceptado',
            'id_profesor' => null, // aún no asignado
        ]
    );

    return back()->with('mensaje', 'Solicitud aceptada.');
}

public function inicio()
{
    return view('admin.inicioAdmin');
}

}
