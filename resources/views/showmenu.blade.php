@extends('layout.mainlayout')     {{-- pakai kerangka layout/mainlayout.blade.php --}}

@section('title', $title)     {{-- isi judul tab dengan $title dari MenuController --}}

@section('content')     {{-- mulai isi halaman --}}

    @php
        $message = 'Hello Maison Céval, I would like to order the ' . $menu->name . ' (' . $menu->priceLabel() . ').';     // pesan order default berisi nama menu dan harganya
    @endphp     {{-- selesai blok PHP --}}

    <section class="product {{ $catalog->is_seasonal ? 'product--seasonal' : '' }}"> {{-- cek kl seasonal ga --}}
        <div class="container">     {{-- pembungkus lebar konten --}}
            <div class="product__grid" style="--accent: {{ $catalog->color }}">     {{-- grid 2 kolom (foto & info); --accent = warna katalog --}}
                <div class="product__media">     {{-- kolom foto --}}
                    <div class="arch {{ $catalog->is_seasonal ? 'arch--gold' : '' }}">     {{-- bingkai lengkung, emas kalau katalog musiman --}}
                        <img src="/{{ $menu->image }}" alt="{{ $menu->name }}" width="900" height="1200">     {{-- foto menu --}}
                    </div>     {{-- tutup bingkai --}}
                </div>     {{-- tutup kolom foto --}}

                <div class="product__info">     {{-- kolom info --}}
                    <p class="eyebrow">{{ $catalog->name }} · {{ $category->name }}</p>     {{-- nama katalog · nama kategori --}}
                    <h1 class="product__name">{{ $menu->name }}</h1>     {{-- nama menu --}}
                    <p class="product__price">{{ $menu->priceLabel() }}</p>     {{-- harga dari priceLabel() --}}

                    <p class="product__desc">{{ $menu->description }}</p>     {{-- deskripsi menu --}}

                    {{-- kalo ada variant --}}
                    @if (count($menu->variantList()) > 0)     {{-- kalau menu punya varian --}}
                        <div class="product__block">     {{-- blok varian --}}
                            <h2 class="product__label">{{ count($menu->variantList()) > 1 ? 'Choose a flavour' : 'Flavour' }}</h2>     {{-- judulnya "Choose a flavour" kalau varian lebih dari 1 --}}
                            <ul class="variant-list">     {{-- daftar varian --}}
                                @foreach ($menu->variantList() as $variant)     {{-- loop tiap varian --}}
                                    <li class="variant">     {{-- satu varian --}}
                                        <span>{{ $variant['name'] }}</span>     {{-- nama varian --}}
                                        @isset($variant['price'])     {{-- kalau varian punya harga sendiri --}}
                                            <strong>Rp {{ number_format($variant['price'], 0, ',', '.') }}</strong>     {{-- tampilkan harga varian format Rp 185.000 --}}
                                        @endisset     {{-- tutup isset --}}
                                    </li>     {{-- tutup varian --}}
                                @endforeach     {{-- selesai loop --}}
                            </ul>     {{-- tutup daftar --}}
                        </div>     {{-- tutup blok varian --}}
                    @endif     {{-- tutup if --}}


                    {{-- kl ada includesnya --}}
                    @if ($menu->includes)     {{-- kalau kolom includes ada isinya --}}
                        <div class="product__block product__includes">     {{-- blok includes --}}
                            <h2 class="product__label">Includes</h2>     {{-- judul blok --}}
                            <p><span aria-hidden="true">&#10022;</span> {{ $menu->includes }}</p>     {{-- &#10022; = simbol bintang hiasan, lalu isi includes --}}
                        </div>     {{-- tutup blok --}}
                    @endif     {{-- tutup if --}}


                    {{-- button WA sm back ke catalog --}}
                    <div class="product__actions">     {{-- deretan tombol --}}
                        <a href="{{ $contact->orderUrl($message) }}" class="btn {{ $catalog->is_seasonal ? 'btn--accent' : '' }}" target="_blank" rel="noopener">     {{-- tombol order (WA/IG); warna katalog kalau musiman --}}
                            Order via {{ $contact->orderChannel() }}     {{-- teks tombol, contoh Order via WhatsApp --}}
                        </a>     {{-- tutup tombol order --}}
                        <a href="/catalog/{{ $catalog->slug }}" class="btn btn--ghost">Back to catalog</a>     {{-- tombol kembali ke halaman katalog --}}
                    </div>     {{-- tutup deretan tombol --}}

                    <p class="product__note">Baked to order. Please order ahead and tell us the date you need it.</p>     {{-- catatan kecil --}}
                </div>     {{-- tutup kolom info --}}
            </div>     {{-- tutup grid --}}
        </div>     {{-- tutup container --}}
    </section>     {{-- tutup section produk --}}


    {{-- ============ YOU MAY ALSO LIKE ============ --}}
    @if ($related->isNotEmpty())     {{-- bagian ini hanya muncul kalau ada menu terkait --}}
        <section class="section section--tint">     {{-- section latar tint --}}
            <div class="container">     {{-- pembungkus lebar konten --}}
                <div class="section-head">     {{-- judul section --}}
                    <div>
                        <p class="eyebrow">You may also like</p>     {{-- teks kecil --}}
                        <h2 class="section-title">More from {{ $catalog->name }}</h2>     {{-- judul + nama katalog --}}
                    </div>
                </div>     {{-- tutup judul --}}
                <div class="product-grid">     {{-- grid kartu produk --}}
                    @foreach ($related as $item)     {{-- loop menu terkait (maks 4) --}}
                        @include('layout.productcard', ['menu' => $item])     {{-- tampilkan kartu produk --}}
                    @endforeach     {{-- selesai loop --}}
                </div>     {{-- tutup grid --}}
            </div>     {{-- tutup container --}}
        </section>     {{-- tutup section --}}
    @endif     {{-- tutup if --}}

@endsection     {{-- selesai isi halaman --}}
