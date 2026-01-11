<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        /**
         * PENTING:
         * - Ini API (React Native / Postman)
         * - Tidak pakai halaman login (web)
         * - Jika belum login → return JSON 401
         */
        $middleware->redirectTo(function ($request) {
            if ($request->expectsJson()) {
                return null;
            }

            return null; // JANGAN redirect ke route('login')
        });

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
