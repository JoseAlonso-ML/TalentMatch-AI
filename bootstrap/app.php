<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Render (y la mayoria de PaaS) termina el TLS en un reverse proxy.
        // Confiamos en las cabeceras X-Forwarded-* para que sesiones/CSRF usen HTTPS.
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'rol' => \App\Http\Middleware\VerificarRol::class,
        ]);
        // si no hay sesion, Laravel manda al login; si ya hay, al panel
        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/panel');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
