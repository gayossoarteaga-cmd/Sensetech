<?php

namespace App\Http\Controllers;

use App\Models\Notificacion;
use App\Models\NotificacionVista;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificacionController extends Controller
{
    // Mostrar todas las notificaciones (admin)
    public function index()
    {
        $notificaciones = Notificacion::orderBy('created_at', 'desc')->get();
        return view('notificaciones.index', compact('notificaciones'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        return view('notificaciones.create');
    }

    // Guardar nueva notificación
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'mensaje' => 'required|string',
            'tipo_destinatario' => 'required|in:profesor,estudiante,ambos',
        ]);

        $notificacion = Notificacion::create([
            'titulo' => $request->titulo,
            'mensaje' => $request->mensaje,
            'tipo_destinatario' => $request->tipo_destinatario,
            'creado_por' => Auth::id(),
        ]);

        // Obtener destinatarios
        $usuarios = User::where(function ($query) use ($request) {
            if ($request->tipo_destinatario == 'profesor') {
                $query->where('rol', 'profesor');
            } elseif ($request->tipo_destinatario == 'estudiante') {
                $query->where('rol', 'estudiante');
            }
        })->get();

        if ($request->tipo_destinatario == 'ambos') {
            $usuarios = User::whereIn('rol', ['profesor', 'estudiante'])->get();
        }

        // Insertar notificación como no leída para cada usuario
        foreach ($usuarios as $usuario) {
            NotificacionVista::create([
                'notificacion_id' => $notificacion->id,
                'usuario_id' => $usuario->id,
                'leido' => false,
            ]);
        }

        return redirect()->route('notificaciones.index')->with('success', 'Notificación creada correctamente.');
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $notificacion = Notificacion::findOrFail($id);
        return view('notificaciones.edit', compact('notificacion'));
    }

    // Actualizar notificación
    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'mensaje' => 'required|string',
            'tipo_destinatario' => 'required|in:profesor,estudiante,ambos',
        ]);

        $notificacion = Notificacion::findOrFail($id);
        $notificacion->update([
            'titulo' => $request->titulo,
            'mensaje' => $request->mensaje,
            'tipo_destinatario' => $request->tipo_destinatario,
        ]);

        return redirect()->route('notificaciones.index')->with('success', 'Notificación actualizada correctamente.');
    }

    // Eliminar notificación
    public function destroy($id)
    {
        $notificacion = Notificacion::findOrFail($id);
        $notificacion->delete();

        return redirect()->route('notificaciones.index')->with('success', 'Notificación eliminada correctamente.');
    }

    // Mostrar notificaciones del usuario actual
    public function misNotificaciones()
{
    $usuarioId = Auth::id();

    $notificaciones = NotificacionVista::with('notificacion')
        ->where('usuario_id', $usuarioId)
        ->orderByDesc('created_at')
        ->get();

    return view('notificaciones.mis', compact('notificaciones'));
}


    // Marcar como leída
    public function marcarLeida($id)
    {
        $vista = NotificacionVista::where('id', $id)
            ->where('usuario_id', Auth::id())
            ->firstOrFail();

        $vista->update([
            'leido' => true,
            'fecha_lectura' => now(),
        ]);

        return back()->with('success', 'Notificación marcada como leída.');
    }


}

