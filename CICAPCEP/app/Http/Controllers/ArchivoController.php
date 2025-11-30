<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Archivo;
use App\Models\Curso;

class ArchivoController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'titulo' => 'required|string|max:255',
        'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
    ]);

    // Guardar el archivo (si se sube)
    $archivo = null;
    if ($request->hasFile('imagen')) {
        $path = $request->file('imagen')->store('imagenes', 'public');

        $archivo = Archivo::create([
            'nombre' => $request->file('imagen')->getClientOriginalName(),
            'ruta' => $path,
            'tipo' => 'imagen',
            'extension' => $request->file('imagen')->getClientOriginalExtension(),
        ]);
    }

    // Crear el curso y asociar la imagen
    Curso::create([
        'titulo' => $request->titulo,
        'id_archivo' => $archivo ? $archivo->id_archivo : null
    ]);

    return redirect()->back()->with('success', 'Curso creado con imagen');
}

}
