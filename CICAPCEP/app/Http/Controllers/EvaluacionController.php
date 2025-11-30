<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Evaluacion;
use App\Models\Archivo;
use App\Models\Foto;
use Illuminate\Support\Facades\Storage;

class EvaluacionController extends Controller
{
    public function index()
    {
        $evaluaciones = Evaluacion::all(); // Esto retorna una colección, no un solo modelo
        return view('evaluaciones.evaluaciones', compact('evaluaciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('evaluaciones.crear_evaluacion');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre_evaluacion' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        // 1️ Creamos el evaluacion primero
        $evaluacion = Evaluacion::create([
            'nombre_evaluacion' => $request->nombre_evaluacion,
            'descripcion' => $request->descripcion,
        ]);
         // Si hay imagen, guardamos en la tabla archivo y asociamos en la tabla foto
        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $path = $imagen->store('imagenes', 'public');
            
            // Crear el archivo
            $archivo = Archivo::create([
                'nombre_archivo' => $imagen->getClientOriginalName(),
                'url' => $path,
                'tipo_archivo' => 'foto',  // Tipo de archivo, en este caso es una imagen
                'extension' => $imagen->getClientOriginalExtension(),
            ]);

            // Asociamos el archivo con el evaluacion en la tabla foto usando relación polimórfica
            Foto::create([
                'id_archivo' => $archivo->id_archivo,
                'fotoable_id' => $evaluacion->id_evaluacion,
                'fotoable_type' => Evaluacion::class,  // El tipo de la entidad que tiene la foto, en este caso es el evaluacion
            ]);
        }

        return response()->json([
            'message' => 'Evaluacion creada exitosamente',
            'evaluacion' => $evaluacion
        ], 201);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         // Asegúrate de usar `findOrFail` para obtener un solo evaluacion
         $evaluacion = Evaluacion::findOrFail($id); // Esto devolverá un solo evaluacion o un error si no lo encuentra
         return response()->json($evaluacion);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Asegúrate de que $evaluacion es un solo objeto y no una colección
        $evaluacion = Evaluacion::findOrFail($id);
        return view('evaluaciones.crear_evaluacion', compact('evaluacion'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $evaluacion = Evaluacion::findOrFail($id);

        $evaluacion->nombre_evaluacion = $request->nombre_evaluacion;
        $evaluacion->descripcion = $request->descripcion;
    
        if ($request->hasFile('imagen')) {
            // Elimina la imagen anterior si es necesario
            if ($evaluacion->foto) {
                Storage::delete('public/' . $evaluacion->foto->archivo->url);
            }
    
            // Guarda la nueva imagen
            $path = $request->file('imagen')->store('evaluacions', 'public');
    
            // Aquí debes actualizar tu relación, por ejemplo:
            $foto = $evaluacion->foto ?: new Foto();
            $foto->archivo()->updateOrCreate([], ['url' => $path]);
    
            $evaluacion->foto()->save($foto);
        }
    
        $evaluacion->save();
    
        return response()->json(['message' => 'evaluacion actualizado con éxito']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         // Asegúrate de que estás eliminando un solo evaluacion
         $evaluacion = Evaluacion::findOrFail($id); // Recuperamos un solo evaluacion, no una colección
         $evaluacion->delete();
         return response()->json(['message' => 'Evaluación eliminada correctamente']);
    }

    public function buscarEvaluaciones(Request $request)
{
    $search = $request->input('search');

    $evaluaciones = Evaluacion::when($search, function ($query, $search) {
        return $query->where('nombre_evaluacion', 'like', '%' . $search . '%');
    })->get();

    return view('evaluaciones.evaluaciones', compact('evaluaciones'));
}

}
