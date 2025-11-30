<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Archivo;
use App\Models\Foto;

class FotoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $user = Auth::user();  // Obtener al usuario autenticado

        // Si hay imagen, guardamos en la tabla archivo y asociamos en la tabla foto
        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $path = $imagen->store('imagenes', 'public');  // Guardar la imagen en el disco 'public'

            // Crear el archivo en la tabla 'archivo'
            $archivo = Archivo::create([
                'nombre_archivo' => $imagen->getClientOriginalName(),
                'url' => $path,
                'tipo_archivo' => 'foto',
                'extension' => $imagen->getClientOriginalExtension(),
            ]);

            // Asociar con tabla 'foto'
            Foto::create([
                'id_archivo' => $archivo->id_archivo,
                'fotoable_id' => $user->id,
                'fotoable_type' => User::class,
            ]);

            // Devolver la URL pública (opcional)
            $url_publica = asset('storage/' . $archivo->url);

            return response()->json([
                'message' => 'Foto subida exitosamente',
                'user' => $user,
                'url_foto' => $url_publica
            ], 201);
        }

        return response()->json([
            'message' => 'No se subió ninguna imagen'
        ], 400);
    }
}
