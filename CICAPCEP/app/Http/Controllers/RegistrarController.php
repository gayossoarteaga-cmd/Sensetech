<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Estudiante;
use App\Models\Profesor;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegistrarController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'matricula'=>['required','string', 'max:20'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'rol' => ['required'],
        ]);
        /* $user = new User();
        $user->fill($request->only(['nombre_curso', 'descripcion']));
        $user->save();*/

        $usuario=User::create([
            'name' => $request['name'],
            'matricula' => $request['matricula'], // Agregar matrícula
            'email' => $request['email'],
            'password' => Hash::make($request['password']),
            'rol' => $request['rol']  
        ]);

        if ($request->rol === 'estudiante') {
            Estudiante::create([
                'id_usuario' => $usuario->id,
                // otros campos específicos de estudiante si los tienes
            ]);
        }elseif($request->rol === 'profesor'){
            Profesor::create([
                'id_usuario' => $usuario->id,
            ]);
        }
        return response()->json([
            'message' => 'Usuario creado exitosamente',
            'curso' => 'uu',
        ], 201);
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Asegúrate de que $curso es un solo objeto y no una colección
        $user = User::findOrFail($id);
        //dd($user);
        if (!$user) {
            return redirect()->route('auth.register')->with('error', 'Usuario no encontrado.');
        }    
        return view('auth.register', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    $user = User::findOrFail($id);

    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'matricula' => ['required', 'string', 'max:20'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $id],
        'password' => ['nullable', 'string', 'min:8', 'confirmed'], // Opcional para permitir actualizar sin cambiarla
        'rol' => ['required'],
    ]);

    $user->fill($request->only(['name', 'matricula', 'email', 'rol']));

    // Si la contraseña está presente, la encriptamos antes de guardarla
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return response()->json([
        'message' => 'Usuario actualizado exitosamente',
        'usuario' => $user
    ]);
    }
    public function updatePassword(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Encriptamos la nueva contraseña antes de guardarla
        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json([
            'message' => 'Contraseña actualizada exitosamente'
        ]);
    }

}
