<?php     // pembuka file PHP

use Illuminate\Foundation\Application;     // class utama aplikasi Laravel
use Illuminate\Foundation\Configuration\Exceptions;     // pengaturan penanganan error
use Illuminate\Foundation\Configuration\Middleware;     // pengaturan middleware
use Illuminate\Http\Request;     // Request, dipakai di pengaturan error di bawah

return Application::configure(basePath: dirname(__DIR__))     // bikin aplikasi Laravel, folder dasarnya = folder project
    ->withRouting(     // daftarkan file-file route
        web: __DIR__.'/../routes/web.php',     // route website ada di routes/web.php
        commands: __DIR__.'/../routes/console.php',     // command artisan buatan sendiri ada di routes/console.php
        health: '/up',     // alamat /up untuk cek server hidup atau tidak
    )     // tutup withRouting
    ->withMiddleware(function (Middleware $middleware): void {     // tempat mendaftarkan middleware global (masih kosong)
        //
    })     // tutup withMiddleware
    ->withExceptions(function (Exceptions $exceptions): void {     // pengaturan error / exception
        $exceptions->shouldRenderJsonWhen(     // kapan error ditampilkan sebagai JSON (bukan halaman HTML)
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),     // kalau alamatnya api/* atau browser minta JSON
        );     // tutup shouldRenderJsonWhen
    })->create();     // tutup withExceptions lalu jalankan create() untuk membuat aplikasinya
