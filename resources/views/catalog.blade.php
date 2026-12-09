@extends('layout.mainlayout')     {{-- pakai kerangka layout/mainlayout.blade.php --}}

@section('title', $title)     {{-- isi judul tab dengan $title dari CatalogController --}}

@section('content')     {{-- mulai isi halaman --}}

    {{-- ============ BANNER (colour from the catalog's "color" column) ============ --}}
    <section class="catalog-hero {{ $catalog->is_seasonal ? 'catalog-hero--seasonal' : '' }}" style="--accent: {{ $catalog->color }}"> {{-- cek sesonal bkn --}}
        <div class="catalog-hero__lights" aria-hidden="true"></div>     {{-- efek lampu kelap-kelip (hiasan, diatur CSS) --}}
        <div class="container catalog-hero__grid">     {{-- grid 2 kolom: teks dan foto --}}
            <div class="catalog-hero__copy">     {{-- kolom teks --}}
                <p class="eyebrow eyebrow--gold">     {{-- teks kecil warna emas --}}
                    {{ $catalog->is_seasonal ? 'Limited edition' : 'All year round' }} · {{ $menus->count() }} items {{-- kl sesaonal limited edition --}}
                </p>     {{-- tutup teks kecil --}}
                <h1 class="catalog-hero__title">{{ $catalog->name }}</h1>     {{-- nama katalog --}}
                <p class="catalog-hero__lead">{{ $catalog->description }}</p>     {{-- deskripsi katalog --}}
                <a href="#products" class="btn btn--gold">See the products</a>     {{-- scroll ke daftar produk di bawah --}}
            </div>     {{-- tutup kolom teks --}}
            <div class="catalog-hero__visual">     {{-- kolom foto --}}
                <div class="arch arch--gold">     {{-- bingkai lengkung dengan garis emas --}}
                    <img src="/{{ $catalog->image }}" alt="{{ $catalog->name }}" width="900" height="1200" fetchpriority="high">     {{-- foto sampul katalog --}}
                </div>     {{-- tutup bingkai --}}
            </div>     {{-- tutup kolom foto --}}
        </div>     {{-- tutup grid --}}
    </section>     {{-- tutup banner --}}

    {{-- ============ PRODUCTS, grouped by category ============ --}}
    <section class="section" id="products">     {{-- section produk; id tujuan tombol See the products --}}
        <div class="container">     {{-- pembungkus lebar konten --}}
            @if ($menus->isEmpty()) {{-- kl categorynya ga ada menu --}}
                <p class="empty-state">Products for this catalog will be announced soon.</p>     {{-- pesan kalau katalog belum punya produk --}}
            @endif     {{-- tutup if --}}

            @foreach ($categories as $category) {{-- dari CatalogController, looping per category --}}
                @php
                    $items = $menus->where('category_id', $category->id);     // ambil menu katalog ini yang kategorinya sama dengan kategori yang di-loop
                @endphp     {{-- selesai blok PHP --}}

                @continue($items->isEmpty())     {{-- kalau kategori ini tidak punya menu, lewati (tidak ditampilkan) --}}

                <div class="menu-group">     {{-- satu grup kategori --}}
                    <div class="menu-group__head">     {{-- judul grup --}}
                        <h2 class="menu-group__title">{{ $category->name }}</h2>     {{-- nama kategori --}}
                        <p>{{ $category->description }}</p>     {{-- deskripsi kategori --}}
                    </div>     {{-- tutup judul grup --}}
                    <div class="product-grid">     {{-- grid kartu produk --}}
                        @foreach ($items as $menu) {{-- looping per menu --}}
                            @include('layout.productcard', ['menu' => $menu])     {{-- tampilkan kartu produk (layout/productcard.blade.php) --}}
                        @endforeach     {{-- selesai loop menu --}}
                    </div>     {{-- tutup grid --}}
                </div>     {{-- tutup grup --}}
            @endforeach     {{-- selesai loop kategori --}}
        </div>     {{-- tutup container --}}
    </section>     {{-- tutup section produk --}}

    {{-- ============ OTHER CATALOGS ============ --}}
    @if ($catalogs->count() > 1)     {{-- bagian katalog lain hanya muncul kalau katalog aktif lebih dari 1 --}}
        <section class="section section--tint">     {{-- section dengan latar tint --}}
            <div class="container">     {{-- pembungkus lebar konten --}}
                <div class="section-head">     {{-- judul section --}}
                    <div>
                        <p class="eyebrow">Keep exploring</p>     {{-- teks kecil --}}
                        <h2 class="section-title">Other catalogs</h2>     {{-- judul section --}}
                    </div>
                </div>     {{-- tutup judul --}}
                <div class="catalog-cards">     {{-- grid kartu katalog --}}
                    @foreach ($catalogs as $other)     {{-- loop semua katalog aktif --}}
                        @continue($other->id == $catalog->id)     {{-- lewati katalog yang sedang dibuka --}}
                        @include('layout.catalogcard', ['catalog' => $other])     {{-- tampilkan kartu katalog lain --}}
                    @endforeach     {{-- selesai loop --}}
                </div>     {{-- tutup grid --}}
            </div>     {{-- tutup container --}}
        </section>     {{-- tutup section --}}
    @endif     {{-- tutup if --}}

@endsection     {{-- selesai isi halaman --}}
