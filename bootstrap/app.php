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
        // Formulario público de las landing pages: se envía también desde landings exportadas
        // a otros dominios (Hostinger), donde no existe token CSRF. Tiene throttle y campo trampa.
        $middleware->validateCsrfTokens(except: ['api/landings/*/prospectos']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Si el envío completo excede post_max_size (p. ej. muchas fotos pesadas), regresar al formulario con un aviso claro
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, Request $request) {
            if ($request->expectsJson()) {
                return null;
            }

            return back()->withErrors([
                'fotos_nuevas' => 'Las fotografías juntas pesan más de lo que permite el servidor (' . ini_get('post_max_size') . ' por envío). Súbelas en partes o reduce su tamaño.',
            ]);
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
