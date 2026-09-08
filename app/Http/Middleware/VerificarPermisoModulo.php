<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarPermisoModulo
{
    public function handle(Request $request, Closure $next, string $modulo): Response
    {
        abort_unless($request->user()?->puedeAcceder($modulo), 403);

        return $next($request);
    }
}
