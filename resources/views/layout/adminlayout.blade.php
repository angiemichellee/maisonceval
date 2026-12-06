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
    <link rel="stylesheet" href="/css/maison.css?v=8">
</head>
<body class="admin">
    <header class="admin-bar">
        <div class="container admin-bar__inner">
            <a href="/admin" class="admin-bar__brand">
                <img src="/images/logo-mark.png" alt="" width="28" height="33">
                Admin Maison Céval
            </a>
            {{-- menu admin hanya tampil kalau sudah login --}}
            @auth
                <nav class="admin-bar__nav">
                    <a href="/admin">Dashboard</a>
                    <a href="/admin/menus">Menu</a>
                    <a href="/" target="_blank">Lihat website</a>
                    <span class="admin-bar__user">{{ auth()->user()->name }}</span>
                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit" class="btn btn--small btn--ghost">Logout</button>
                    </form>
                </nav>
            @endauth
        </div>
    </header>

    <main class="container admin-main">
        {{-- pesan sukses dari ->with('success', '...') di controller --}}
        @if (session('success'))
            <p class="admin-alert">{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>
