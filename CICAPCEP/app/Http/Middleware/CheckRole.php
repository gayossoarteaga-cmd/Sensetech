<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
/**El archivo CheckRole sirve para restringir el acceso a ciertas rutas dependiendo del rol 
 * del usuario autenticado. Si el usuario no tiene el rol adecuado, se le redirige a una 
 * página específica o se le muestra un mensaje de error. */
class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
    if (!in_array(auth()->user()->rol, $roles)) {
        return redirect('/');
    }

    return $next($request);
}

}
