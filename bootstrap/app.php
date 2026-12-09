<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // FIX: percayai proxy Vercel agar Laravel tahu koneksi aslinya HTTPS
        $middleware->trustProxies(at: '*');

        $middleware->redirectGuestsTo(function (Request $request) {
            if (! $request->expectsJson()) {
                session()->flash('error', 'Silakan masuk atau daftar akun pelanggan terlebih dahulu untuk melakukan reservasi kamar.');
            }
            return route('login');
        });

        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->reportable(function (\Throwable $e) {
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('error_logs')) {
                    \App\Models\ErrorLog::create([
                        'level' => 'ERROR',
                        'message' => mb_substr($e->getMessage() ?: get_class($e), 0, 65000),
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                        'url' => request() ? request()->fullUrl() : null,
                        'user_id' => \Illuminate\Support\Facades\Auth::id(),
                    ]);
                }
            } catch (\Throwable $ignored) {
                // Abaikan error logging agar tidak terjadi loop exception
            }
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();