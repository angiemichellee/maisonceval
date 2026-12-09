@extends('layout.mainlayout')     {{-- pakai kerangka layout/mainlayout.blade.php --}}

@section('title', $title)     {{-- isi judul tab dengan $title dari MenuController --}}

@section('content')     {{-- mulai isi halaman --}}

    <section class="page-hero">     {{-- judul halaman bagian atas --}}
        <div class="container">     {{-- pembungkus lebar konten --}}
            <p class="eyebrow eyebrow--center">Menu</p>     {{-- teks kecil --}}

            @if ($selected == null) {{-- buat filter, kl all keluar all menu. kl filter sesuai sama kategorinya --}}
                <h1 class="page-hero__title">Our Menu</h1>     {{-- judul kalau tidak ada filter --}}
                <p class="page-hero__lead">Every cake, tart and treat we bake, with prices. Everything is made to order.</p>     {{-- teks penjelas --}}
            @else     {{-- kalau sedang filter kategori --}}
                <h1 class="page-hero__title">{{ $selected->name }}</h1>     {{-- judul = nama kategori yang dipilih --}}
                <p class="page-hero__lead">{{ $selected->description }}</p>     {{-- deskripsi kategori --}}
            @endif     {{-- tutup if --}}
        </div>     {{-- tutup container --}}
    </section>     {{-- tutup section judul --}}


    <section class="section section--flush-top">     {{-- section isi menu, tanpa jarak atas --}}
        <div class="container">     {{-- pembungkus lebar konten --}}

            {{-- Button Category filter: All / Cheesecakes / Tarts / Little Treats --}}
            <nav class="filter" aria-label="Filter by category">     {{-- deretan tombol filter --}}
                <a href="/menu" class="filter__pill {{ $selected == null ? 'is-active' : '' }}">All</a> 
                @foreach ($categories as $category)     {{-- loop semua kategori jadi tombol filter --}}
                    <a href="/menu/category/{{ $category->slug }}"     {{-- link ke /menu/category/slug-kategori --}}
                        class="filter__pill {{ $selected != null && $selected->id == $category->id ? 'is-active' : '' }}">{{ $category->name }}</a>     {{-- tombol aktif kalau id kategori sama dengan kategori yang dipilih --}}
                @endforeach     {{-- selesai loop --}}
            </nav>     {{-- tutup nav filter --}}

            {{-- SEARCH: /menu?search=matcha --}}
            <form action="/menu" method="GET" class="menu-search">     {{-- form GET: isi kotak cari dikirim lewat URL ?search= --}}
                <label for="search" class="sr-only">Search the menu</label>     {{-- label untuk screen reader --}}
                <input type="text" id="search" name="search" value="{{ $search }}" placeholder="Search a cake, e.g. matcha">     {{-- kotak cari; value = $search supaya kata yang dicari tetap muncul --}}
                <button type="submit" class="btn btn--small">Search</button>     {{-- tombol cari --}}
            </form>     {{-- tutup form --}}

            @if ($search != '')     {{-- kalau sedang mencari sesuatu --}}
                <p class="menu-search__result">     {{-- teks hasil pencarian --}}
                    Results for "{{ $search }}" · <a href="/menu">Show all</a>     {{-- tampilkan kata yang dicari + link untuk reset --}}
                </p>     {{-- tutup paragraf --}}
            @endif     {{-- tutup if --}}

            {{-- kl kategori ga ada menunya / pencarian tidak ketemu --}}
            @if ($menus->isEmpty())     {{-- kalau tidak ada menu di halaman ini --}}
                @if ($search != '')     {{-- karena pencarian tidak ketemu --}}
                    <p class="empty-state">No cakes match "{{ $search }}". Try another word.</p>     {{-- pesan tidak ketemu --}}
                @else     {{-- karena kategori belum punya menu --}}
                    <p class="empty-state">No cakes here yet. Please check back soon.</p>     {{-- pesan kosong --}}
                @endif     {{-- tutup if dalam --}}
            @endif     {{-- tutup if luar --}}

            {{-- loop per katalog kyk Everyday Menu, Christmas Collection --}}
            @foreach ($catalogs as $catalog)     {{-- loop tiap katalog aktif --}}
                @php
                    $items = $menus->where('catalog_id', $catalog->id);     // ambil menu di halaman ini yang katalognya sama
                @endphp     {{-- selesai blok PHP --}}

                @continue($items->isEmpty())     {{-- kalau katalog ini tidak punya menu di halaman ini, lewati --}}

                <div class="menu-group" id="{{ $catalog->slug }}" style="--accent: {{ $catalog->color }}">     {{-- satu grup katalog; --accent = warna katalog --}}
                    <div class="menu-group__head">     {{-- judul grup --}}
                        <h2 class="menu-group__title">{{ $catalog->name }}</h2>     {{-- nama katalog --}}
                        <p>{{ $catalog->tagline }}</p>     {{-- tagline katalog --}}
                        <a href="/catalog/{{ $catalog->slug }}" class="link-arrow menu-group__link">View catalog <span aria-hidden="true">&rarr;</span></a>     {{-- link ke halaman katalog --}}
                    </div>     {{-- tutup judul grup --}}
                    <div class="product-grid">     {{-- grid kartu produk --}}
                        @foreach ($items as $menu) {{-- loop per menu --}}
                            @include('layout.productcard', ['menu' => $menu])     {{-- tampilkan kartu produk --}}
                        @endforeach     {{-- selesai loop menu --}}
                    </div>     {{-- tutup grid --}}
                </div>     {{-- tutup grup --}}
            @endforeach     {{-- selesai loop katalog --}}

            {{-- tombol halaman: ‹ 1 2 3 › --}}
            <div class="pagination-wrap">     {{-- pembungkus tombol halaman --}}
                {{ $menus->links() }}     {{-- links() = bikin tombol pagination otomatis (gaya Bootstrap 5) --}}
            </div>     {{-- tutup pembungkus --}}
        </div>     {{-- tutup container --}}
    </section>     {{-- tutup section --}}

@endsection     {{-- selesai isi halaman --}}
