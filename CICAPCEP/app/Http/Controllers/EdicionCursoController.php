<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EdicionCurso;
use App\Models\Curso;

class EdicionCursoController extends Controller
{
    public function ver_ediciones_un_curso($id_curso){
          //busca el al estudiante que le corresponde ese id
        $curso=Curso::findOrFail($id_curso);
        //return view('cursos.edicion_curso', compact('ediciones'));
        $ediciones= EdicionCurso::where('id_curso', $id_curso)->get();
        return view('cursos.edicion_curso', compact('curso','ediciones'));
    }
    public function create($id){
        //Asegúrate de que $curso es un solo objeto y no una colección
        $curso = Curso::findOrFail($id);
        return view('cursos.crear_edicion_curso', compact('curso'));
    }

    public function crear(Request $request)
    {
        $request->validate([
            'id_curso'=> 'required',
            'fecha_inicio' => 'required',
            'fecha_fin' => 'required',
        ]);

        $ultimoNumero = EdicionCurso::where('id_curso', $request->id_curso)
                            ->max('numero_edicion');

        $nuevoNumero = $ultimoNumero ? $ultimoNumero + 1 : 1;

        $edicion = new EdicionCurso();
        $edicion->fill($request->only(['id_curso','fecha_inicio', 'fecha_fin']));
        $edicion->numero_edicion = $nuevoNumero; // <--- Asegúrate de que esta línea esté aquí
        $edicion->save();

        return response()->json([
            'message' => 'Nueva Edicion de curso creada exitosamente',
            'edicion' => $edicion
        ], 201);
    }

}
