<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Autorizacion por roles: uso en rutas -> middleware('rol:Administrador,Reclutador')
class VerificarRol
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $usuario = $request->user();

        if (!$usuario || !in_array($usuario->rol->nombre_rol, $roles)) {
            abort(403, 'No tienes permiso para entrar a esta seccion.');
        }

        return $next($request);
    }
}
