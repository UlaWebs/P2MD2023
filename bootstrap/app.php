<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        // Provider aplikasi didaftarkan lewat bootstrap/providers.php.
        // RouteServiceProvider sengaja DIPERTAHANKAN (lihat keputusan upgrade):
        // ia yang memuat routes/web.php & routes/api.php serta mendefinisikan
        // konstanta HOME dan rate limiter 'api'. Karena itu withRouting() di
        // bawah tidak lagi memuat web/api agar route tidak terdaftar ganda.
    ])
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Alias middleware yang menunjuk kelas kustom aplikasi. Alias lain
        // (auth.basic, can, signed bawaan, throttle, verified, dll.) sudah
        // disediakan default oleh Laravel 11.
        $middleware->alias([
            'auth'   => \App\Http\Middleware\Authenticate::class,
            'guest'  => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'signed' => \App\Http\Middleware\ValidateSignature::class,
        ]);

        // Pertahankan Sanctum stateful pada grup 'api' (keputusan upgrade:
        // hindari regresi autentikasi SPA). Di Laravel 10 baris ini ter-comment
        // di Kernel; untuk setara perilaku runtime sebenarnya ia tidak aktif,
        // namun sesuai arahan kita AKTIFKAN sekarang dan audit pemakaian nyata
        // setelah test hijau.
        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Setara dontFlash pada App\Exceptions\Handler lama.
        $exceptions->dontFlash([
            'current_password',
            'password',
            'password_confirmation',
        ]);
    })->create();
