<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

return Application::configure(basePath: dirname(__DIR__))

    // =============================
    // ROUTING (WEB + API)
    // =============================
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',   // ⬅️ WAJIB UNTUK API
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    // =============================
    // MIDDLEWARE
    // =============================
    ->withMiddleware(function (Middleware $middleware): void {

        // Middleware untuk API + Sanctum
        $middleware->api([
            EnsureFrontendRequestsAreStateful::class,
        ]);

        // (opsional) Web middleware tetap default
        $middleware->web([
            // Laravel otomatis mengisi middleware web
        ]);
    })

    // =============================
    // EXCEPTION HANDLER
    // =============================
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })

    ->create();
