<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $usuario = $request->user();

        if (! $usuario || ! $usuario->rol || ! in_array($usuario->rol->rol_nombre, $roles, true)) {
            abort(Response::HTTP_FORBIDDEN, 'No tienes permisos para realizar esta acción.');
        }

        return $next($request);
    }
}
