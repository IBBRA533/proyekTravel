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
    ->withMiddleware(function (Middleware $middleware) {
        // 1. Pengecualian CSRF untuk integrasi Next.js
        $middleware->validateCsrfTokens(except: [
            '/api-login', 
            '/api/*',
        ]);

        // 2. TAMBAHKAN INI: Mendaftarkan alias middleware 'role'
        // Ini agar Laravel mengenali 'role:admin' atau 'role:mitra' di rute
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            // Jika kamu tidak pakai Spatie, pastikan arahkan ke file Middleware buatanmu sendiri
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();