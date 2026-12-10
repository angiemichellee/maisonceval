@extends('layout.mainlayout')     {{-- pakai kerangka layout/mainlayout.blade.php --}}

@section('title', $title)

@section('content')

    <section class="page-hero">
        <div class="container">
            <p class="eyebrow eyebrow--center">Menu</p>

            @if ($selected == null) {{-- buat filter, kl all keluar all menu. kl filter sesuai sama kategorinya --}}
                <h1 class="page-hero__title">Our Menu</h1>
                <p class="page-hero__lead">Every cake, tart and treat we bake, with prices. Everything is made to order.</p>
            @else
                <h1 class="page-hero__title">{{ $selected->name }}</h1>
                <p class="page-hero__lead">{{ $selected->description }}</p>
            @endif
        </div>
    </section>


    <section class="section section--flush-top">
        <div class="container">

            {{-- Button Category filter: All / Cheesecakes / Tarts / Little Treats --}}
            <nav class="filter" aria-label="Filter by category">
                <a href="/menu" class="filter__pill {{ $selected == null ? 'is-active' : '' }}">All</a> 
                @foreach ($categories as $category)     {{-- loop semua kategori jadi tombol filter --}}
                    <a href="/menu/category/{{ $category->slug }}"
                        class="filter__pill {{ $selected != null && $selected->id == $category->id ? 'is-active' : '' }}">{{ $category->name }}</a>     {{-- tombol aktif kalau id kategori sama dengan kategori yang dipilih --}}
                @endforeach
            </nav>

            {{-- SEARCH: /menu?search=matcha --}}
            <form action="/menu" method="GET" class="menu-search">     {{-- form GET: isi kotak cari dikirim lewat URL ?search= --}}
                <label for="search" class="sr-only">Search the menu</label>
                <input type="text" id="search" name="search" value="{{ $search }}" placeholder="Search a cake, e.g. matcha">
                <button type="submit" class="btn btn--small">Search</button>
            </form>

            @if ($search != '')     {{-- kalau sedang mencari sesuatu --}}
                <p class="menu-search__result">
                    Results for "{{ $search }}" · <a href="/menu">Show all</a>
                </p>
            @endif

            {{-- kl kategori ga ada menunya / pencarian tidak ketemu --}}
            @if ($menus->isEmpty())     {{-- kalau tidak ada menu di halaman ini --}}
                @if ($search != '')     {{-- karena pencarian tidak ketemu --}}
                    <p class="empty-state">No cakes match "{{ $search }}". Try another word.</p>
                @else
                    <p class="empty-state">No cakes here yet. Please check back soon.</p>
                @endif
            @endif

            {{-- loop per katalog kyk Everyday Menu, Christmas Collection --}}
            @foreach ($catalogs as $catalog)     {{-- loop tiap katalog aktif --}}
                @php
                    $items = $menus->where('catalog_id', $catalog->id);     // ambil menu di halaman ini yang katalognya sama
                @endphp

                @continue($items->isEmpty())     {{-- kalau katalog ini tidak punya menu di halaman ini, lewati --}}

                <div class="menu-group" id="{{ $catalog->slug }}" style="--accent: {{ $catalog->color }}">
                    <div class="menu-group__head">
                        <h2 class="menu-group__title">{{ $catalog->name }}</h2>
                        <p>{{ $catalog->tagline }}</p>
                        <a href="/catalog/{{ $catalog->slug }}" class="link-arrow menu-group__link">View catalog <span aria-hidden="true">&rarr;</span></a>
                    </div>
                    <div class="product-grid">
                        @foreach ($items as $menu) {{-- loop per menu --}}
                            @include('layout.productcard', ['menu' => $menu])     {{-- tampilkan kartu produk --}}
                        @endforeach
                    </div>
                </div>
            @endforeach

            {{-- tombol halaman: ‹ 1 2 3 › --}}
            <div class="pagination-wrap">
                {{ $menus->links() }}     {{-- links() = bikin tombol pagination otomatis (gaya Bootstrap 5) --}}
            </div>
        </div>
    </section>

@endsection
