<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\EvaluacionController;
use App\Http\Controllers\VerEstudiantesController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\EvaluacionEstudianteController;
use App\Http\Controllers\UnEstudianteController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\DescargaController;
use App\Http\Controllers\EdicionCursoController;
//use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\RegistrarController;
use App\Http\Controllers\ProfesorController;
use App\Http\Controllers\ArchivoController;
use App\Http\Controllers\FotoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Mi primer vista es el login
Route::get('/', function () {
    return redirect('/login');
});

//vista terminos & condiciones

Auth::routes();

/**************Ruta publica */
Route::get('/politicas', function () { return view('termino_condiciones', ['nombre' => 'terminos']); });

/*******************ADMINISTRADOR *************************************************/
Route::middleware(['auth', 'admin'])->group(function () {
    //panel de inicio para usuario administrador
    Route::get('/admin/inicio', [DescargaController::class, 'index'])->name('admin.inicioAdmin');
    //Ruta para ver usuarios
    Route::get('/usuarios/inicio', [AdminController::class, 'usuarios'])->name('admin.usuarios.index');
     /********************rutas referentes a los usuario*****************/
    Route::get('admin/registrar', [RegistrarController::class, 'create'])->name('register');
    Route::post('registrar', [RegistrarController::class, 'store'])->name('registrar.usuario');
    // uupdate datos del usario
    Route::get('actualizar/usuario/{id}', [RegistrarController::class, 'edit'])->name('actual');
    //Route::post('actualizar/user/{id}', [RegistrarController::class, 'update'])->name('actualizar.usuario');
    Route::put('/actualizar/user/{id}', [RegistrarController::class, 'update'])->name('actualizar.usuario');
    //update contraseña
    Route::put('actualizar/contra/usuario', [RegistrarController::class, 'updatePassword'])->name('actualizar.contra');
});

/*********************************Rutas para PROFESORES y ADMINISTRADOR *************************************/
Route::middleware(['auth', 'checkrole:admin,profesor'])->group(function () {
    /********************rutas referentes a cursos*****************/
    Route::resource('admin/cursos', CursoController::class)->names([
        'index' => 'admin.cursos.index',
        'create' => 'admin.cursos.create',
        'store' => 'admin.cursos.store',
        'show' => 'admin.cursos.show',
        'edit' => 'admin.cursos.edit',
        'update' => 'admin.cursos.update',
        'destroy' => 'admin.cursos.destroy',
    ]);
    //ver la edicion de un curso especifico
    Route::get('cursos/edicion/{id_curso}', [EdicionCursoController::class, 'ver_ediciones_un_curso'])->name('curso.ediciones');
    //crear nueva edicion de curso
    Route::get('cursos/edicion/crear/{id_curso}', [EdicionCursoController::class, 'create'])->name('edicion.crear');
    Route::post('crear', [EdicionCursoController::class, 'crear'])->name('crear.edicion');

    /********************rutas referentes a evaluaciones*****************/
    Route::resource('admin/evaluaciones', EvaluacionController::class)->names([
        'index' => 'admin.evaluaciones.index',
        'create' => 'admin.evaluaciones.create',
        'store' => 'admin.evaluaciones.store',
        'show' => 'admin.evaluaciones.show',
        'edit' => 'admin.evaluaciones.edit',
        'update' => 'admin.evaluaciones.update',
        'destroy' => 'admin.evaluaciones.destroy',
    ]);
     /********************rutas referentes a descargas*****************/
    Route::get('/descargas', [DescargaController::class, 'index'])->name('admin.descargas.index');
    // Ruta para mostrar la vista de cursos
    Route::get('/descargas/cursos', [DescargaController::class, 'cursos'])->name('descargas.cursos.index');
    // Ruta para mostrar la vista de evaluaciones
    Route::get('/descargas/evaluaciones', [DescargaController::class, 'evaluaciones'])->name('descargas.evaluaciones.index');
    ///Generar pdf
    Route::get('/descargas/evaluaciones/pdf', [DescargaController::class, 'createPDF'])->name('evaluaciones.pdf');
    ///Generar pdf
    Route::get('/descargas/cursos/pdf', [DescargaController::class, 'createCursoPDF'])->name('cursos.pdf');
    
    /************Archivos */
    //subir fotos de cursos
    Route::post('/curso/archivo/foto', [ArchivoController::class, 'subirFoto'])->name('curso.archivo.foto');
    //subir fotos de evaluacion
    Route::post('/evaluacion/archivo/foto', [ArchivoController::class, 'subirFoto'])->name('evaluacion.archivo.foto');

});
    /*****************************Rutas para profesores */
Route::middleware(['auth', 'profesor'])->group(function () {
    //dashboard
    Route::get('/profesor/dashboard', [ProfesorController::class, 'index'])->name('profesor.inicioProfesor');
     /********************rutas referentes a estudiantes*****************/
     Route::resource('admin/estudiantes', VerEstudiantesController::class)->names([
        'index' => 'admin.estudiantes.index',
        'create' => 'admin.estudiantes.create',
        'store' => 'admin.estudiantes.store',
        'show' => 'admin.estudiantes.show',
        'edit' => 'admin.estudiantes.edit',
        'update' => 'admin.estudiantes.update',
        'destroy' => 'admin.estudiantes.destroy',
    ]);

    /********************rutas referentes a otras*****************/
    //resources no acepta parametros en sus rutas
    Route::get('admin/evaluacionestd/create/{id_estudiante}', 
    [EvaluacionEstudianteController::class, 'create'])
    ->name('admin.evaluacionestd.create');
    Route::post('admin/evaluacionestd', 
    [EvaluacionEstudianteController::class, 'store'])
    ->name('admin.evaluacionestd.store');
    //inscripciones
    Route::get('admin/inscripciones/create/{id_estudiante}', [InscripcionController::class, 'create'])
    ->name('inscripciones.create');
    Route::post('admin/inscripciones', [InscripcionController::class, 'store'])
        ->name('inscripciones.store');
    Route::get('admin/ediciones/{idCurso}', [InscripcionController::class, 'getEdiciones']);
    //ver un estudiante
    Route::get('admin/estudiante/ver/{id_estudiante}', [UnEstudianteController::class, 'index'])
    ->name('admin.verunestudiante');
    // Ruta para manejar la subida de documentos
    Route::post('/documentos/subir', [DocumentoController::class, 'subirDocumento'])->name('documentos.subir');
    Route::get('/documentos/ver/{id_estudiante}/{id_origen}/{tipo_origen}', [DocumentoController::class, 'verDocumentos'])->name('documentos.ver');
    //descargas de un estudiante
    //Route::get('descargas/ver/{id_estudiante}', [UnEstudianteController::class, 'obtenerEvaluaciones'])->name('descargas.estudiante');
    //descargas de un estudiante
    Route::get('descargas/ver/{id_estudiante}', [UnEstudianteController::class, 'obtenerDescargas'])
    ->name('descargas.estudiante');
    //subir documento
    Route::post('/archivo/documento', [ArchivoController::class, 'subirDocumento'])->name('archivo.documento');
    Route::get('/informacion/profesor', [ProfesorController::class, 'info'])->name('datos.profesor');
    

});
Route::middleware(['auth', 'checkrole:profesor,estudiante'])->group(function () {
    //subir foto
    Route::post('/usuario/foto', [FotoController::class, 'store'])->name('usuario.foto.store');
});

/****************************ESTUDIANTE ********************************************/
Route::middleware(['auth', 'estudiante'])->group(function () {
    Route::middleware('auth')->get('/dashboard', [EstudianteController::class, 'mostrarCursosYEvaluaciones'])->name('estudiante.inicioEstudiante');
    Route::get('/dashboard', [EstudianteController::class, 'mostrarCursosYEvaluaciones'])->name('estudiante.inicioEstudiante');
    Route::get('/informacion/estudiante', [EstudianteController::class, 'info'])->name('datos.estudiante');
    Route::get('/documentos/cursos', [EstudianteController::class, 'docuCursos'])->name('doc.cursos');
    Route::get('/documentos/{id_usuario}/{id_origen}/{origen}', [DocumentoController::class, 'verDocumentoCurso'])->name('estudiante.documentos.ver');
    //cambia estado al descaargar
    Route::get('/documentos/{id}/descargar', [DocumentoController::class, 'descargarDocumento']) ->name('documentos.descargar');
    //ver documentos estudiante evaluacion
    Route::get('/documentos/eva/{id_estudiante}/{id_origen}/{origen}', [DocumentoController::class, 'verDocumentoEva'])->name('estudiante.documentos.ver.eva');
});

/**********Filtro y Busqueda********************/
Route::get('/cursos/buscar', [CursoController::class, 'buscarCursos'])->name('cursos.buscar');
Route::get('/evaluaciones/buscar', [EvaluacionController::class, 'buscarEvaluaciones'])->name('evaluaciones.buscar');
Route::get('/estudiantes', [EstudianteController::class, 'index'])->name('estudiantes.index');


/************nuevas funciones de estudiante ******* */
Route::get('/estudiante/cursos', [CursoEstudianteController::class, 'index'])->name('estudiante.cursos');
Route::get('/estudiante/mis-cursos', [CursoEstudianteController::class, 'misCursos'])->name('estudiante.mis-cursos');
Route::get('/estudiante/mis-evaluaciones', [EvaluacionEstudianteController::class, 'index'])->name('estudiante.mis-evaluaciones');
Route::get('/estudiante/notificaciones', [NotificacionController::class, 'index'])->name('estudiante.notificaciones');


/****cursos no inscritos* */





    // Aquí puedes agregar más rutas para el estudiante, como por ejemplo:
    // Route::get('/estudiante/mis-cursos', [...])->name('estudiante.mis-cursos');
    // Route::get('/estudiante/mis-evaluaciones', [...])->name('estudiante.mis-evaluaciones');
    // Route::get('/estudiante/notificaciones', [...])->name('estudiante.notificaciones');


use App\Http\Controllers\Estudiante\CursoDisponibleController;

Route::middleware(['auth'])->group(function () {
    Route::get('/estudiante/cursos', [CursoDisponibleController::class, 'index'])->name('estudiante.cursos');
    Route::post('/estudiante/solicitar/{cursoId}', [CursoDisponibleController::class, 'solicitar'])->name('solicitar.curso');
});

use App\Http\Controllers\Admin\SolicitudesCursoController;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/solicitudes', [SolicitudesCursoController::class, 'index'])->name('solicitudes.index');
    Route::post('/solicitudes/{id}/aceptar', [SolicitudesCursoController::class, 'aceptar'])->name('solicitudes.aceptar');
    Route::post('/solicitudes/{id}/rechazar', [SolicitudesCursoController::class, 'rechazar'])->name('solicitudes.rechazar');
});


/****Solicitud de curso busqueda */


Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('solicitudes', [SolicitudesCursoController::class, 'index'])->name('solicitudes.index');
});



Route::get('/admin/inicio', [AdminController::class, 'inicio'])->name('admin.inicioAdmin');

/****Mis solicitudes */


Route::get('/mis-cursos', [EstudianteController::class, 'misCursos'])->name('estudiante.mis-cursos');
Route::get('/mis-cursos', [EstudianteController::class, 'misCursos'])->name('estudiante.mis-cursos')->middleware('auth');
 /***profesor solicitudes */
 Route::get('/profesor/solicitudes', [App\Http\Controllers\ProfesorController::class, 'verSolicitudesAceptadas'])->name('profesor.solicitudes.aceptadas');





Route::middleware(['auth', 'profesor'])->group(function () {
    Route::get('/profesor/solicitudes-aceptadas', [ProfesorController::class, 'solicitudesAceptadas'])
        ->name('solicitudes.aceptadas.profesor');
});

Route::get('/mis-evaluaciones', [EvaluacionEstudianteController::class, 'index'])->name('estudiante.mis-evaluaciones');
/**vista de inicio estudiante  */



/**vista de notififcaciones  */

use App\Http\Controllers\NotificacionController;

Route::middleware(['auth'])->group(function () {
    // Admin
    Route::get('/notificaciones', [NotificacionController::class, 'index'])->name('notificaciones.index');
    Route::get('/notificaciones/create', [NotificacionController::class, 'create'])->name('notificaciones.create');
    Route::post('/notificaciones', [NotificacionController::class, 'store'])->name('notificaciones.store');
    Route::get('/notificaciones/{id}/edit', [NotificacionController::class, 'edit'])->name('notificaciones.edit');
    Route::put('/notificaciones/{id}', [NotificacionController::class, 'update'])->name('notificaciones.update');
    Route::delete('/notificaciones/{id}', [NotificacionController::class, 'destroy'])->name('notificaciones.destroy');

    // Para usuarios
    Route::get('/mis-notificaciones', [NotificacionController::class, 'misNotificaciones'])->name('notificaciones.mis');
    Route::post('/notificaciones/{id}/leida', [NotificacionController::class, 'marcarLeida'])->name('notificaciones.leida');
});
// puedan ver sus notificaiones 
Route::middleware('auth')->group(function () {
    Route::get('/mis-notificaciones', [NotificacionController::class, 'misNotificaciones'])->name('mis.notificaciones');
    Route::post('/notificaciones/{id}/leer', [NotificacionController::class, 'marcarLeida'])->name('notificaciones.leer');
});

use App\Http\Controllers\Auth\ForgotPasswordController;

Route::get('/olvide-contrasena', [ForgotPasswordController::class, 'showForgotForm'])->name('password.forgot');
Route::post('/enviar-correo-reset', [ForgotPasswordController::class, 'sendResetLink'])->name('password.send');
use App\Http\Controllers\SSHController;

Route::get('/ssh-test', [SSHController::class, 'ejecutarComando']);
Route::post('/subir-foto', [FotoController::class, 'store'])->name('foto.store');
