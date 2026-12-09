{{-- Main layout: every page uses @extends('layout.mainlayout') and fills @section('content') --}}
<!DOCTYPE html>     {{-- dokumen HTML5 --}}
<html lang="en">     {{-- bahasa halaman: Inggris --}}
<head>     {{-- bagian head --}}
    <meta charset="UTF-8">     {{-- encoding huruf --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">     {{-- supaya responsif di HP --}}
    <title>@yield('title', 'Maison Céval')</title>     {{-- judul tab; diisi @section('title') dari tiap halaman --}}
    <meta name="description" content="Maison Céval is a cake shop baking Basque burnt cheesecakes, tarts and little treats since 2020. Pure taste. Pure class.">     {{-- deskripsi untuk Google (SEO) --}}
    <meta name="theme-color" content="#FAF8F2">     {{-- warna bar browser di HP --}}

    <link rel="icon" href="/favicon.ico" sizes="any">     {{-- ikon tab browser --}}
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">     {{-- ikon kalau website disimpan di home screen iPhone --}}

    <link rel="preconnect" href="https://fonts.googleapis.com">     {{-- percepat koneksi ke Google Fonts --}}
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>     {{-- percepat koneksi ke server font --}}
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600&family=Marcellus&display=swap" rel="stylesheet">     {{-- ambil font Jost & Marcellus --}}

    {{-- Change the ?v= number after editing the CSS, so browsers load the new version --}}
    <link rel="stylesheet" href="/css/maison.css?v=10">     {{-- file CSS utama website --}}
    <script>document.documentElement.classList.add('js');</script>     {{-- tambah class "js" ke <html>; CSS pakai ini supaya animasi reveal hanya jalan kalau JS aktif --}}
</head>     {{-- tutup head --}}
<body>     {{-- awal isi halaman --}}
    <a class="skip-link" href="#main">Skip to content</a>     {{-- link tersembunyi untuk pengguna keyboard / screen reader, langsung lompat ke isi --}}

    @include('layout.navigation')     {{-- navbar (layout/navigation.blade.php) --}}

    <main id="main">     {{-- isi utama; id="main" tujuan skip link --}}
        @yield('content')     {{-- isi @section('content') dari tiap halaman masuk ke sini --}}

        {{-- "How to order" section, on every page (the "Order now" button scrolls here) --}}
        @include('layout.ordering')     {{-- bagian cara order (layout/ordering.blade.php) --}}
    </main>     {{-- tutup main --}}

    @include('layout.footer')     {{-- footer (layout/footer.blade.php) --}}

    <script src="/js/maison.js?v=10" defer></script>     {{-- file JS; defer = dijalankan setelah HTML selesai dibaca --}}
</body>     {{-- tutup body --}}
</html>     {{-- tutup html --}}
