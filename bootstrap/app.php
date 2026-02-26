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

        // ─── ForceJson: semua request ke /api otomatis Accept: application/json
        // Ini penting supaya error dari Sanctum balik JSON, bukan redirect HTML
        $middleware->api(prepend: [
            \App\Http\Middleware\ForceJson::class,
            \App\Http\Middleware\ApiLogger::class,
        ]);

        // ─── Daftarkan alias middleware supaya bisa dipakai di routes
        $middleware->alias([
            'admin'     => \App\Http\Middleware\AdminOnly::class,
            'is_active' => \App\Http\Middleware\IsActive::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
