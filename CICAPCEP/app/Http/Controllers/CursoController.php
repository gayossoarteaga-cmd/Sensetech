<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//no olvides agregar tu modelo
use App\Models\Curso;
use App\Models\Archivo;
use App\Models\Foto;
use Illuminate\Support\Facades\Storage;

class CursoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cursos = Curso::all(); // Esto retorna una colección, no un solo modelo
        return view('cursos.cursos', compact('cursos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cursos.crear_curso');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre_curso' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        // 1️ Creamos el curso primero
        $curso = Curso::create([
            'nombre_curso' => $request->nombre_curso,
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

            // Asociamos el archivo con el curso en la tabla foto usando relación polimórfica
            Foto::create([
                'id_archivo' => $archivo->id_archivo,
                'fotoable_id' => $curso->id_curso,
                'fotoable_type' => Curso::class,  // El tipo de la entidad que tiene la foto, en este caso es el curso
            ]);
        }

        return response()->json([
            'message' => 'Curso creado exitosamente',
            'curso' => $curso
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         // Asegúrate de usar `findOrFail` para obtener un solo curso
         $curso = Curso::findOrFail($id); // Esto devolverá un solo curso o un error si no lo encuentra
         return response()->json($curso);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Asegúrate de que $curso es un solo objeto y no una colección
        $curso = Curso::findOrFail($id);
        return view('cursos.crear_curso', compact('curso'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $curso = Curso::findOrFail($id);

    $curso->nombre_curso = $request->nombre_curso;
    $curso->descripcion = $request->descripcion;

    if ($request->hasFile('imagen')) {
        // Elimina la imagen anterior si es necesario
        if ($curso->foto) {
            Storage::delete('public/' . $curso->foto->archivo->url);
        }

        // Guarda la nueva imagen
        $path = $request->file('imagen')->store('cursos', 'public');

        // Aquí debes actualizar tu relación, por ejemplo:
        $foto = $curso->foto ?: new Foto();
        $foto->archivo()->updateOrCreate([], ['url' => $path]);

        $curso->foto()->save($foto);
    }

    $curso->save();

    return response()->json(['message' => 'Curso actualizado con éxito']);
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         // Asegúrate de que estás eliminando un solo curso
         $curso = Curso::findOrFail($id); // Recuperamos un solo curso, no una colección
         $curso->delete();
         return response()->json(['message' => 'Curso eliminado exitosamente']);
    }
    
    public function buscarCursos(Request $request)
{
    $search = $request->input('search');

    $cursos = Curso::when($search, function ($query, $search) {
        return $query->where('nombre_curso', 'like', '%' . $search . '%');
    })->get();

    return view('cursos.cursos', compact('cursos'));
}

}
