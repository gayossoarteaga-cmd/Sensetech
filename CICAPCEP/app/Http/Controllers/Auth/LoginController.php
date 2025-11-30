<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/admin/inicio';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->check()) {
                $role = auth()->user()->rol;
    
                // Redirigir al dashboard según el rol
                return match ($role) {
                    'admin' => redirect()->route('admin.inicioAdmin'),
                    'profesor' => redirect()->route('profesor.inicioProfesor'),
                    'estudiante' => redirect()->route('estudiante.inicioEstudiante'),
                    default => redirect('/home'),
                };
            }
    
            return $next($request);
        })->except('logout');
        
        $this->middleware('auth')->only('logout');
    }
    public function username()
    {
        return 'matricula'; // Cambiar 'email' por 'matricula' para iniciar sesion con matricula
    }
    protected function validateLogin(Request $request)
    {
        $request->validate([
            'matricula' => 'required|string|exists:users,matricula', // Validar matrícula
            'password' => 'required|string',
        ]);
    }
    protected function authenticated(Request $request, $user)
    {
        //dd($user->rol);

        if ($user->rol === 'admin') {
            return redirect()->route('admin.inicioAdmin');
        }
    
        if ($user->rol === 'profesor') {
            return redirect()->route('profesor.inicioProfesor');
        }
    
        return redirect()->route('estudiante.inicioEstudiante');
    }

   
    /**
 * Override del mensaje por defecto cuando falla el login.
 */
protected function sendFailedLoginResponse(Request $request)
{
    return redirect()->back()
        ->withInput($request->only($this->username(), 'remember'))
        ->withErrors([
            $this->username() => 'Usuario o contraseña incorrecta.',
        ]);
}

}
