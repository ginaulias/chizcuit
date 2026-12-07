<?php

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
        // Railway (dan hosting lain) memakai proxy di depan container:
        // TLS berakhir di proxy, lalu diteruskan ke Apache lewat HTTP.
        // Tanpa ini Laravel mengira request-nya HTTP, lalu membuat
        // URL/form http:// sehingga Chrome menampilkan peringatan
        // "Form is not secure" di setiap pindah navigasi.
        $middleware->trustProxies(at: '*');

        // Alias middleware admin: dipakai di routes/web.php sebagai ->middleware('admin')
        // Hanya user yang login DAN role-nya admin yang boleh lewat.
        $middleware->alias([
            'admin' => \App\Http\Middleware\IsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
