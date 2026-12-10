{{-- Layout khusus halaman admin: @extends('layout.adminlayout') --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin · Maison Céval')</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600&family=Marcellus&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/maison.css?v=10">
</head>
<body class="admin">
    @auth     {{-- @auth = isi di bawah ini hanya muncul kalau sudah login --}}
        {{-- sudah login: sidebar + isi halaman --}}
        <div class="admin-shell">
            <aside class="admin-side">
                <a href="/admin" class="admin-side__brand">
                    <img src="/images/logo-light.png" alt="Maison Céval" width="584" height="613">
                </a>

                <nav class="admin-side__nav">
                    <a href="/admin" class="{{ request()->is('admin') ? 'is-active' : '' }}">Dashboard</a>     {{-- request()->is('admin') = cek URL sekarang; kalau sama, kasih class is-active --}}
                    <a href="/admin/menus" class="{{ request()->is('admin/menus*') ? 'is-active' : '' }}">Menu</a>     {{-- admin/menus* = semua URL yang diawali admin/menus (index, create, edit) --}}
                    <a href="/admin/catalogs" class="{{ request()->is('admin/catalogs*') ? 'is-active' : '' }}">Katalog</a>     {{-- aktif di semua halaman admin/catalogs... --}}
                    <a href="/" target="_blank">Lihat website</a>
                </nav>

                <div class="admin-side__user">
                    <span>{{ auth()->user()->name }}</span>
                    <form action="/logout" method="POST">     {{-- form logout pakai POST (bukan link biasa) --}}
                        @csrf     {{-- token CSRF wajib untuk semua form POST di Laravel --}}
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </aside>

            <main class="admin-main">
                {{-- pesan sukses dari ->with('success', '...') di controller --}}
                @if (session('success'))     {{-- kalau ada pesan sukses di session --}}
                    <p class="admin-alert">{{ session('success') }}</p>
                @endif
                @if (session('error'))     {{-- kalau ada pesan error di session (misal gagal hapus katalog) --}}
                    <p class="admin-alert admin-alert--error">{{ session('error') }}</p>
                @endif

                @yield('content')     {{-- di sini isi @section('content') dari tiap halaman admin dimasukkan --}}
            </main>
        </div>
    @else
        {{-- belum login (halaman login) --}}
        @yield('content')     {{-- isi halaman login tanpa sidebar --}}
    @endauth
</body>
</html>
