<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Se usa junto con "auth", así que aquí ya hay un usuario
        abort_unless($request->user()->esAdmin(), 403, 'Solo el Administrador puede acceder a esta sección.');

        return $next($request);
    }
}
