{{-- Layout khusus halaman admin: @extends('layout.adminlayout') --}}
<!DOCTYPE html>     {{-- dokumen HTML5 --}}
<html lang="id">     {{-- bahasa halaman: Indonesia --}}
<head>     {{-- bagian head: pengaturan halaman (tidak tampil) --}}
    <meta charset="UTF-8">     {{-- encoding huruf --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">     {{-- supaya tampilan menyesuaikan lebar layar HP --}}
    <title>@yield('title', 'Admin · Maison Céval')</title>     {{-- judul tab; diisi dari @section('title') di tiap halaman, default 'Admin · Maison Céval' --}}
    <link rel="icon" href="/favicon.ico" sizes="any">     {{-- ikon tab browser --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">     {{-- percepat koneksi ke Google Fonts --}}
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>     {{-- percepat koneksi ke server file font --}}
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600&family=Marcellus&display=swap" rel="stylesheet">     {{-- ambil font Jost & Marcellus dari Google Fonts --}}
    <link rel="stylesheet" href="/css/maison.css?v=10">     {{-- file CSS utama; ?v=10 supaya browser ambil versi terbaru --}}
</head>     {{-- tutup head --}}
<body class="admin">     {{-- class "admin" dipakai CSS untuk gaya khusus admin --}}
    @auth     {{-- @auth = isi di bawah ini hanya muncul kalau sudah login --}}
        {{-- sudah login: sidebar + isi halaman --}}
        <div class="admin-shell">     {{-- pembungkus sidebar + isi --}}
            <aside class="admin-side">     {{-- sidebar kiri --}}
                <a href="/admin" class="admin-side__brand">     {{-- logo, klik ke dashboard --}}
                    <img src="/images/logo-light.png" alt="Maison Céval" width="584" height="613">     {{-- logo versi terang --}}
                </a>     {{-- tutup link logo --}}

                <nav class="admin-side__nav">     {{-- menu navigasi admin --}}
                    <a href="/admin" class="{{ request()->is('admin') ? 'is-active' : '' }}">Dashboard</a>     {{-- request()->is('admin') = cek URL sekarang; kalau sama, kasih class is-active --}}
                    <a href="/admin/menus" class="{{ request()->is('admin/menus*') ? 'is-active' : '' }}">Menu</a>     {{-- admin/menus* = semua URL yang diawali admin/menus (index, create, edit) --}}
                    <a href="/admin/catalogs" class="{{ request()->is('admin/catalogs*') ? 'is-active' : '' }}">Katalog</a>     {{-- aktif di semua halaman admin/catalogs... --}}
                    <a href="/" target="_blank">Lihat website</a>     {{-- buka website di tab baru --}}
                </nav>     {{-- tutup nav --}}

                <div class="admin-side__user">     {{-- bagian user di bawah sidebar --}}
                    <span>{{ auth()->user()->name }}</span>     {{-- nama admin yang sedang login --}}
                    <form action="/logout" method="POST">     {{-- form logout pakai POST (bukan link biasa) --}}
                        @csrf     {{-- token CSRF wajib untuk semua form POST di Laravel --}}
                        <button type="submit">Logout</button>     {{-- tombol logout --}}
                    </form>     {{-- tutup form --}}
                </div>     {{-- tutup bagian user --}}
            </aside>     {{-- tutup sidebar --}}

            <main class="admin-main">     {{-- area isi halaman di kanan --}}
                {{-- pesan sukses dari ->with('success', '...') di controller --}}
                @if (session('success'))     {{-- kalau ada pesan sukses di session --}}
                    <p class="admin-alert">{{ session('success') }}</p>     {{-- tampilkan pesannya --}}
                @endif     {{-- tutup if --}}
                @if (session('error'))     {{-- kalau ada pesan error di session (misal gagal hapus katalog) --}}
                    <p class="admin-alert admin-alert--error">{{ session('error') }}</p>     {{-- tampilkan pesan error warna merah --}}
                @endif     {{-- tutup if --}}

                @yield('content')     {{-- di sini isi @section('content') dari tiap halaman admin dimasukkan --}}
            </main>     {{-- tutup main --}}
        </div>     {{-- tutup admin-shell --}}
    @else     {{-- kalau belum login --}}
        {{-- belum login (halaman login) --}}
        @yield('content')     {{-- isi halaman login tanpa sidebar --}}
    @endauth     {{-- tutup @auth --}}
</body>     {{-- tutup body --}}
</html>     {{-- tutup html --}}
