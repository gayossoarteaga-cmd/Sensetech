<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    // Aquí puedes sobrescribir el comportamiento de 'registered'
    protected function registered(Request $request, $user)
    {
        // Redirigir al admin al dashboard con un mensaje de éxito
        return redirect()->route('admin.dashboard')->with('success', 'Usuario registrado exitosamente');
    }
    
    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    //protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('guest');
        $this->middleware('auth'); // Permitir solo a usuarios autenticados (como admin)
        //$this->middleware('admin');
        $this->middleware('admin');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'matricula'=>['required','string', 'max:20'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'matricula' => $data['matricula'], // Agregar matrícula
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'rol' => 'estudiante',  
        ]);
    }
    //Añadi esto para redirigir una vez que he registrado un nuevo estudiante
    protected function redirectTo()
    {
        if (auth()->user()->rol === 'admin') {
            return '/admin';
        }
        return '/dashboard';
    }
}
