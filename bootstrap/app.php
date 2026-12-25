<?php

use App\Http\Middleware\ApplyShopSettings;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: ApplyShopSettings::class);
        // Mengganti password mengeluarkan akun dari semua perangkat lain.
        $middleware->authenticateSessions();
        // Tautan di email memakai host dari request, jadi host palsu harus ditolak.
        $middleware->trustHosts();
        // Midtrans tidak punya token CSRF; keasliannya diperiksa lewat signature.
        $middleware->validateCsrfTokens(except: ['webhook/midtrans']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
