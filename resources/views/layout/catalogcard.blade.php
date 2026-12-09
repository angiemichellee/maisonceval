{{--
    One catalog card (photo with the catalog name). Used with:
        @include('layout.catalogcard', ['catalog' => $catalog])
--}}
@php
    $count = $catalog->countMenus();     // hitung jumlah menu yang tampil di katalog ini
@endphp     {{-- selesai blok PHP --}}
<a href="/catalog/{{ $catalog->slug }}" class="catalog-card" style="--accent: {{ $catalog->color }}" data-reveal> {{-- /catalog/everyday --}}
    <img src="/{{ $catalog->image }}" alt="" loading="lazy" width="900" height="1200">     {{-- foto sampul katalog --}}
    <div class="catalog-card__body">     {{-- isi teks di atas foto --}}
        <span class="catalog-card__count">     {{-- teks kecil jumlah item --}}
            {{ $count }} {{ $count == 1 ? 'item' : 'items' }} {{-- keterangan jumlah item --}}
            @if ($catalog->is_seasonal) · Limited edition @endif     {{-- kalau katalog musiman, tambahkan teks Limited edition --}}
        </span>     {{-- tutup span jumlah --}}
        <h3 class="catalog-card__name">{{ $catalog->name }}</h3>     {{-- nama katalog --}}
        <p>{{ $catalog->tagline }}</p>     {{-- tagline katalog --}}
        <span class="catalog-card__cta">Explore the catalog &rarr;</span>     {{-- teks ajakan, &rarr; = tanda panah --}}
    </div>     {{-- tutup body kartu --}}
</a>     {{-- tutup link kartu --}}
