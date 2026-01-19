<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    // Bagian ini mengatur "routing" (daftar URL / halaman / endpoint) untuk aplikasi.
    // Laravel diberi tahu file mana yang menyimpan route:
    // - web     : route untuk halaman web (blade, form, login, dashboard, dll)
    // - commands: route untuk perintah artisan (console commands)
    // - health  : endpoint health check (misal untuk cek server hidup) di URL "/up"
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )

    // Bagian ini mengatur middleware global / alias middleware.
    // Middleware itu seperti "penjaga" sebelum request masuk ke controller.
    ->withMiddleware(function (Middleware $middleware): void {

        // alias() = mendaftarkan nama singkat untuk middleware.
        // Di sini kita membuat alias:
        // 'role' -> RoleMiddleware
        //
        // Jadi di routes bisa dipakai seperti:
        // Route::middleware('role:admin')->group(...)
        // Artinya: hanya role admin yang boleh mengakses route tersebut.
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })

    // Bagian ini untuk konfigurasi handling exception (error).
    // Saat ini belum diisi (kosong), artinya Laravel pakai default behavior.
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })

    // create() = membuat instance aplikasi Laravel berdasarkan konfigurasi di atas.
    ->create();
