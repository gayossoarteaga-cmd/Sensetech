<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Documento;
use App\Models\User;
use App\Models\Archivo;
use App\Models\Inscripcion;
use App\Models\EvaluacionEstudiante;
use App\Models\Curso;
use App\Models\Estudiante;
use Carbon\Carbon;

class DocumentoController extends Controller
{
    public function index(){
        $documentos = Documento::all(); // Esto retorna una colección, no un solo modelo
        return view('cursos.cursos', compact('cursos'));
    }
    public function subirDocumento(Request $request) 
{
    $request->validate([
        'archivo' => 'required|mimes:pdf|max:2048',
        'tipo_documento' => 'required|string',
        'otra_opcion' => 'nullable|string',
        'tipo_origen' => 'required|in:inscripcion,evaluacion',
        'id_origen' => 'required|integer',
        'id_estudiante' => 'required|exists:users,id',
    ]);

    // Si seleccionó "otro", usamos el campo de texto adicional
    $tipo_documento = $request->input('tipo_documento') === 'otro'
        ? $request->input('otra_opcion')
        : $request->input('tipo_documento');

    if (empty($tipo_documento)) {
        return back()->withErrors(['tipo_documento' => 'Debes especificar el tipo de documento.']);
    }

    // Guardar archivo
    $rutaArchivo = $request->file('archivo')->store('documentos', 'public');

    $arch = new Archivo();
    $arch->nombre_archivo = $request->file('archivo')->getClientOriginalName();
    $arch->url = $rutaArchivo;
    $arch->tipo_archivo = 'documento';
    $arch->extension = $request->file('archivo')->getClientOriginalExtension();
    $arch->save();

    // Guardar documento
    $documento = new Documento();
    $documento->origen = $request->tipo_origen;
    $documento->tipo_documento = $tipo_documento;
    $documento->estado = 0;
    $documento->id_archivo = $arch->id_archivo;

    $documento->documentable_id = $request->id_origen;
    $documento->documentable_type = $request->tipo_origen === 'inscripcion'
        ? Inscripcion::class
        : EvaluacionEstudiante::class;

    $documento->save();

    return back()->with('success', 'Documento subido correctamente');
}

    ///esta funcion es para ver los documentos como usuario profesor y admin
    public function verDocumentos($id_estudiante, $id_origen, $tipo_origen)
    {
        // Obtener el estudiante por ID
        $estudiante = Estudiante::findOrFail($id_estudiante);

        // Determinar el modelo relacionado según el tipo_origen
        $modelType = $tipo_origen === 'inscripcion'
            ? Inscripcion::class
            : EvaluacionEstudiante::class;

        // Buscar los documentos con relación polimórfica
        $documentos = Documento::where('documentable_id', $id_origen)
                            ->where('documentable_type', $modelType)
                            ->get();

        // Retornar la vista con los documentos y el estudiante
        return view('documentos.ver_documentos', compact('documentos', 'estudiante'));
    }

    //esta funcion es para ver los documentos como usuario estudiante
    public function verDocumentoCurso($id_usuario, $id_origen, $tipo_origen)
    {
        $usuario = User::findOrFail($id_usuario);
        $estudiante = $usuario->estudiante;
    
        if (!$estudiante) {
            abort(404, 'Estudiante no encontrado');
        }
    
        // Determina el modelo a usar según el tipo de origen
        $documentableType = $tipo_origen === 'inscripcion'
            ? \App\Models\Inscripcion::class
            : \App\Models\EvaluacionEstudiante::class;
    
        // Consulta correcta con morph
        $documentos = Documento::where('documentable_id', $id_origen)
                                ->where('origen', $tipo_origen)
                                ->where('documentable_type', $documentableType)
                                ->with('archivo')
                                ->get();
    
        return view('estudiante.cursos_doc', compact('documentos', 'estudiante'));
    }
    

    //esta funcion es para ver los documentos como usuario estudiante
    public function verDocumentoEva($id_estudiante, $id_origen, $origen)
    {
        // Verifica que el estudiante existe
        $estudiante = User::findOrFail($id_estudiante);

        // Consulta para obtener los documentos
        // Obtener los documentos asociados al estudiante y al origen usando relaciones
            $documentos = Documento::where('documentable_id', $id_origen)
            ->where('origen', $origen)
            ->with('archivo') // para traer datos del archivo
            ->get();

        // Verifica que la consulta tenga resultados
        return view('estudiante.cursos_doc', compact('documentos', 'estudiante'));
    }
    //cambia estado al descargar el documento
    public function descargarDocumento($id)
    {
        $documento = Documento::findOrFail($id);

          // Verificar si el documento está marcado como no descargado (estado = 0)
            if ($documento->estado == 0) {
                // Cambiar el estado a 1 y actualizar la fecha de descarga
                $documento->estado = 1;
                $documento->ultima_descarga = now();
            } else {
                // Si el documento ya fue descargado antes, solo actualizamos la fecha de descarga
                $documento->ultima_descarga = now();
            }

            // Guardar los cambios en la base de datos
            $documento->save();


        // Ruta completa del archivo
        $archivoRuta = storage_path('app/public/' . $documento->archivo->url);

        // Verifica si el archivo existe
        if (!file_exists($archivoRuta)) {
            abort(404, 'Archivo no encontrado.');
        }

        // Descarga el archivo
        return response()->download($archivoRuta);
    }




}
