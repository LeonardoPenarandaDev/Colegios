<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restringe una ruta a ciertos roles: ->middleware('rol:directivo,administrativo,docente').
 *
 * El menú solo oculta opciones; esta es la verificación real en el servidor, para que nadie entre a una
 * pantalla de otro rol escribiendo la dirección. Los controladores compartidos pueden añadir reglas más
 * finas (por ejemplo, un docente solo ve sus propias asignaciones).
 */
class VerificarRol
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        abort_unless(in_array($request->user()?->role?->value, $roles, true), 403);

        return $next($request);
    }
}
