<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Maneja una solicitud entrante.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Verificamos si el usuario está identificado
        // 2. Usamos la función isAdmin() que creamos en el modelo User
        if (Auth::check() && Auth::user()->isAdmin()) {
            return $next($request); // Tiene permiso, puede pasar
        }

        // Si no es admin, lo mandamos a la página principal con un mensaje
        return redirect('/')->with('error', 'No tienes permisos para acceder a esta sección.');
    }
}