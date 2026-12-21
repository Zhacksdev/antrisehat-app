<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Azure App Service menerima HTTPS di front end lalu meneruskan ke container
        // sebagai HTTP dengan header X-Forwarded-Proto: https. Tanpa ini, Laravel
        // membuat semua URL (link, action form, redirect) dengan http:// dan browser
        // menolak mengirim form dari halaman https ke alamat http.
        // Host tidak diambil dari X-Forwarded-Host karena App Service sudah meneruskan
        // header Host asli; ini juga mencegah host palsu di jalur VM yang tanpa proxy.
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR
                | Request::HEADER_X_FORWARDED_PORT
                | Request::HEADER_X_FORWARDED_PROTO,
        );

        // Aplikasi tidak memakai autentikasi (PRD bagian 9), sehingga endpoint
        // utama dibuka untuk klien JSON/curl tanpa token CSRF.
        $middleware->validateCsrfTokens(except: [
            'antrean',
            'antrean/*',
            'janji-temu',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
