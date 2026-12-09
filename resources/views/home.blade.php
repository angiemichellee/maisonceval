@extends('layout.mainlayout')     {{-- pakai kerangka layout/mainlayout.blade.php --}}

@section('title', $title)     {{-- isi judul tab dengan $title dari HomeController --}}

@section('content')     {{-- mulai isi halaman (masuk ke @yield('content') di layout) --}}

    {{-- ============ HERO ============ --}}
    <section class="hero">     {{-- section hero (bagian paling atas) --}}
        <div class="container hero__grid">     {{-- grid 2 kolom: teks kiri, foto kanan --}}
            <div class="hero__copy">     {{-- kolom teks --}}
                <p class="eyebrow">Cake shop · Since 2020</p>     {{-- teks kecil di atas judul --}}
                <h1 class="hero__title">Pure taste.<br><em>Pure class.</em></h1>     {{-- judul besar; <em> dipakai untuk warna beda di baris kedua --}}
                <p class="hero__lead">     {{-- paragraf pembuka --}}
                    Basque burnt cheesecakes, buttery tarts and little treats, baked to order
                    with the finest ingredients and a quiet attention to every detail.
                </p>     {{-- tutup paragraf --}}
                <div class="hero__actions">     {{-- tombol-tombol --}}
                    <a href="/menu" class="btn">See the menu</a>     {{-- ke halaman menu --}}
                    <a href="#ordering" class="btn btn--ghost">How to order</a>     {{-- scroll ke bagian cara order --}}
                </div>     {{-- tutup tombol-tombol --}}

                <dl class="hero__facts">     {{-- daftar fakta singkat (dl = description list) --}}
                    <div><dt>Speciality</dt><dd>Burnt cheesecake</dd></div>     {{-- dt = label, dd = isinya --}}
                    <div><dt>Baked</dt><dd>To order</dd></div>
                    <div><dt>Since</dt><dd>2020</dd></div>
                </dl>     {{-- tutup daftar fakta --}}
            </div>     {{-- tutup kolom teks --}}

            <div class="hero__visual">     {{-- kolom foto --}}
                <div class="arch hero__arch">     {{-- foto utama bentuk lengkung (arch) --}}
                    <img src="/images/products/iceberg-cheesecake.jpg" alt="Iceberg cheesecake with a thick chocolate layer" width="800" height="1200" fetchpriority="high">     {{-- fetchpriority="high" = foto ini dimuat duluan karena paling atas --}}
                </div>     {{-- tutup arch --}}
                <div class="hero__inset">     {{-- foto kecil di pojok --}}
                    <img src="/images/products/lemon-pie-tart.jpg" alt="Lemon pie tart" width="800" height="1200">     {{-- foto lemon pie tart --}}
                </div>     {{-- tutup foto kecil --}}
                <div class="hero__seal" aria-hidden="true">     {{-- stempel bulat berputar (hiasan saja) --}}
                    <svg viewBox="0 0 120 120">     {{-- gambar SVG --}}
                        <defs><path id="seal-circle" d="M60,60 m-46,0 a46,46 0 1,1 92,0 a46,46 0 1,1 -92,0"/></defs>     {{-- bikin jalur lingkaran untuk teks --}}
                        <text><textPath href="#seal-circle">MAISON CÉVAL · PURE TASTE · PURE CLASS ·</textPath></text>     {{-- teks yang mengikuti jalur lingkaran --}}
                    </svg>     {{-- tutup SVG --}}
                    <img src="/images/logo-mark.png" alt="">     {{-- logo di tengah stempel --}}
                </div>     {{-- tutup stempel --}}
            </div>     {{-- tutup kolom foto --}}
        </div>     {{-- tutup grid --}}
    </section>     {{-- tutup section hero --}}

    {{-- ============ CATALOGS (from the catalogs table) ============ --}}
    <section class="section section--tint" id="catalogs">     {{-- section katalog, warna latar beda (tint); id untuk link /#catalogs --}}
        <div class="container">     {{-- pembungkus lebar konten --}}
            <div class="section-head">     {{-- judul section --}}
                <div>
                    <p class="eyebrow">Our catalogs</p>     {{-- teks kecil --}}
                    <h2 class="section-title">Something for every season</h2>     {{-- judul section --}}
                </div>
            </div>     {{-- tutup judul section --}}

            <div class="catalog-cards">     {{-- grid kartu katalog --}}
                @foreach ($catalogs as $catalog)     {{-- loop semua katalog aktif dari HomeController --}}
                    @include('layout.catalogcard', ['catalog' => $catalog])     {{-- tampilkan satu kartu katalog (layout/catalogcard.blade.php) --}}
                @endforeach     {{-- selesai loop --}}
            </div>     {{-- tutup grid --}}
        </div>     {{-- tutup container --}}
    </section>     {{-- tutup section katalog --}}

    {{-- ============ FIND YOUR FAVOURITE (from the categories table) ============ --}}
    <section class="section">     {{-- section kategori --}}
        <div class="container">     {{-- pembungkus lebar konten --}}
            <div class="section-head section-head--center">     {{-- judul rata tengah --}}
                <p class="eyebrow eyebrow--center">Browse</p>     {{-- teks kecil --}}
                <h2 class="section-title">Find your favourite</h2>     {{-- judul section --}}
            </div>     {{-- tutup judul --}}

            <div class="category-tiles">     {{-- grid tile kategori --}}
                @foreach ($categories as $category) {{-- dari HomeController --}}
                    @php
                        // menyaring perkategori dan menyimpan yg id pertama buat cover photo
                        $items = $menus->where('category_id', $category->id);     // ambil menu yang kategorinya sama dengan kategori yang sedang di-loop
                    @endphp     {{-- selesai blok PHP --}}

                    @continue($items->isEmpty()) {{-- kl kategori ga pny menu lgsng lanjut ke kategori lain --}}

                    <a href="/menu/category/{{ $category->slug }}" class="category-tile" data-reveal> {{-- /menu/category/everyday --}}     {{-- tile kategori, klik ke halaman menu per kategori --}}
                        <div class="arch category-tile__media">     {{-- foto bentuk lengkung --}}
                            <img src="/{{ $items->first()->image }}" alt="{{ $category->name }}" loading="lazy" width="600" height="800">     {{-- foto tile = foto menu pertama di kategori ini --}}
                        </div>     {{-- tutup foto --}}
                        <h3 class="category-tile__name">{{ $category->name }}</h3>     {{-- nama kategori --}}
                        <p class="category-tile__desc">{{ $category->description }}</p>     {{-- deskripsi kategori --}}
                        <span class="category-tile__count">{{ $items->count() }} items</span>     {{-- jumlah menu di kategori ini --}}
                    </a>     {{-- tutup tile --}}
                @endforeach     {{-- selesai loop kategori --}}
            </div>     {{-- tutup grid --}}
        </div>     {{-- tutup container --}}
    </section>     {{-- tutup section kategori --}}

@endsection     {{-- selesai isi halaman --}}
