{{--
    One product card. Used with:
        @include('layout.productcard', ['menu' => $menu])
    $catalogs and $categories come from the controller.
    Every card has the same size (see .product-card in maison.css).
--}}
@php
    $menuCatalog = $catalogs->firstWhere('id', $menu->catalog_id);     // cari katalog milik menu ini (dari $catalogs yang dikirim controller)
    $menuCategory = $categories->firstWhere('id', $menu->category_id);     // cari kategori milik menu ini
@endphp     {{-- selesai blok PHP --}}
<article class="product-card" style="--accent: {{ $menuCatalog->color }}" data-reveal>     {{-- satu kartu produk; --accent = warna katalog untuk CSS --}}
    <a href="/menu/{{ $menu->slug }}" class="product-card__link">     {{-- seluruh kartu bisa diklik ke /menu/slug-menu --}}
        <div class="product-card__media">     {{-- area foto --}}
            <img src="/{{ $menu->image }}" alt="{{ $menu->name }}" loading="lazy" width="600" height="600">     {{-- foto produk; loading="lazy" = baru dimuat saat mendekati layar --}}
        </div>     {{-- tutup area foto --}}

        <div class="product-card__body">     {{-- area teks --}}
            <p class="product-card__category">{{ $menuCategory->name }}</p>     {{-- nama kategori (teks kecil) --}}
            <h3 class="product-card__name">{{ $menu->name }}</h3>     {{-- nama menu --}}
            <p class="product-card__desc">{{ $menu->description }}</p>     {{-- deskripsi (dipotong 3 baris oleh CSS) --}}

            <div class="product-card__foot">     {{-- baris bawah kartu --}}
                <span class="product-card__price">{{ $menu->priceLabel() }}</span>     {{-- harga dari fungsi priceLabel() di model Menu --}}
                <span class="product-card__more" aria-hidden="true">Details &rarr;</span>     {{-- teks Details, aria-hidden = diabaikan screen reader --}}
            </div>     {{-- tutup baris bawah --}}
        </div>     {{-- tutup area teks --}}
    </a>     {{-- tutup link --}}
</article>     {{-- tutup kartu --}}
