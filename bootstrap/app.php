<?php

use App\Http\Controllers\PaymentCallbackController;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            // Oturum/CSRF katmanı bilerek yok (açıklaması controller'da).
            Route::post('/odeme/sonuc', PaymentCallbackController::class)->middleware('throttle:60,1')->name('payments.callback');
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Canlıda site, HTTPS'i karşılayan bir vekil sunucunun (Railway) arkasında çalışır.
        // Bu ayar olmadan bağlantılar http:// üretilir ve tarayıcı stilleri engeller.
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PORT | Request::HEADER_X_FORWARDED_PROTO,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
