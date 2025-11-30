<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Role
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Asume que el usuario tiene un método hasRole()
        if (!$request->user() || !$request->user()->hasRole($role)) {
            abort(403, 'No autorizado');
        }

        return $next($request);
    }
}
