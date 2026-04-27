<?php

// ============================================================
// UNTUK LARAVEL 11 — bootstrap/app.php
// Tambahkan withMiddleware() seperti di bawah ini:
// ============================================================

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Daftarkan alias middleware custom
        $middleware->alias([
            'admin.auth' => \App\Http\Middleware\AdminAuth::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();


// ============================================================
// UNTUK LARAVEL 10 — app/Http/Kernel.php
// Tambahkan di bagian $routeMiddleware:
// ============================================================
//
// protected $routeMiddleware = [
//     ...
//     'admin.auth' => \App\Http\Middleware\AdminAuth::class,
// ];
//
// ============================================================
