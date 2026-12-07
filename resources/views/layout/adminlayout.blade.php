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
    @auth
        {{-- sudah login: sidebar + isi halaman --}}
        <div class="admin-shell">
            <aside class="admin-side">
                <a href="/admin" class="admin-side__brand">
                    <img src="/images/logo-light.png" alt="Maison Céval" width="584" height="613">
                </a>

                <nav class="admin-side__nav">
                    <a href="/admin" class="{{ request()->is('admin') ? 'is-active' : '' }}">Dashboard</a>
                    <a href="/admin/menus" class="{{ request()->is('admin/menus*') ? 'is-active' : '' }}">Menu</a>
                    <a href="/admin/catalogs" class="{{ request()->is('admin/catalogs*') ? 'is-active' : '' }}">Katalog</a>
                    <a href="/" target="_blank">Lihat website</a>
                </nav>

                <div class="admin-side__user">
                    <span>{{ auth()->user()->name }}</span>
                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </aside>

            <main class="admin-main">
                {{-- pesan sukses dari ->with('success', '...') di controller --}}
                @if (session('success'))
                    <p class="admin-alert">{{ session('success') }}</p>
                @endif
                @if (session('error'))
                    <p class="admin-alert admin-alert--error">{{ session('error') }}</p>
                @endif

                @yield('content')
            </main>
        </div>
    @else
        {{-- belum login (halaman login) --}}
        @yield('content')
    @endauth
</body>
</html>
