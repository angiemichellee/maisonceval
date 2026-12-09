{{-- Footer with the contact details. $contact comes from the controller (Contact::current()) --}}
<footer class="site-footer" id="contact">     {{-- footer website, id="contact" supaya bisa di-scroll ke #contact --}}
    <div class="container site-footer__grid">     {{-- grid 3 kolom: brand, explore, kontak --}}
        <div class="site-footer__brand">     {{-- kolom brand --}}
            <img src="/images/logo-light.png" alt="Maison Céval, Pure Taste. Pure Class." width="584" height="613" class="site-footer__logo">     {{-- logo versi terang --}}
            <p>Cake shop since 2020. Every cake is baked to order with care, quality and an eye for detail.</p>     {{-- deskripsi singkat toko --}}
        </div>     {{-- tutup kolom brand --}}

        <div>     {{-- kolom link navigasi --}}
            <h2 class="site-footer__title">Explore</h2>     {{-- judul kolom --}}
            <ul class="site-footer__links">     {{-- daftar link --}}
                <li><a href="/">Home</a></li>     {{-- ke home --}}
                <li><a href="/#catalogs">Catalog</a></li>     {{-- ke bagian katalog di home --}}
                <li><a href="/menu">Menu</a></li>     {{-- ke halaman menu --}}
                <li><a href="#ordering">How to Order</a></li>     {{-- scroll ke bagian How to Order di halaman yang sama --}}
            </ul>     {{-- tutup daftar --}}
        </div>     {{-- tutup kolom --}}

        <div>     {{-- kolom kontak --}}
            <h2 class="site-footer__title">Get in touch</h2>     {{-- judul kolom --}}
            <ul class="site-footer__links">     {{-- daftar kontak --}}
                @if ($contact->instagram)     {{-- kalau kolom instagram ada isinya --}}
                    <li><a href="{{ $contact->instagramUrl() }}" target="_blank" rel="noopener">Instagram · {{ '@' . $contact->instagram }}</a></li>     {{-- link IG; '@' . username = gabung teks jadi @maisonceval --}}
                @endif     {{-- tutup if --}}
                @if ($contact->whatsapp)     {{-- kalau ada nomor WhatsApp --}}
                    <li><a href="{{ $contact->orderUrl() }}" target="_blank" rel="noopener">WhatsApp · {{ $contact->whatsapp }}</a></li>     {{-- link order + nomor WA --}}
                @endif     {{-- tutup if --}}
                @if ($contact->email)     {{-- kalau ada email --}}
                    <li><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></li>     {{-- mailto: = klik langsung buka aplikasi email --}}
                @endif     {{-- tutup if --}}
                @if ($contact->address)     {{-- kalau ada alamat --}}
                    <li class="site-footer__muted">{{ $contact->address }}</li>     {{-- tampilkan alamat (teks pudar) --}}
                @endif     {{-- tutup if --}}
                @if ($contact->opening_hours)     {{-- kalau ada jam buka --}}
                    <li class="site-footer__muted">{{ $contact->opening_hours }}</li>     {{-- tampilkan jam buka --}}
                @endif     {{-- tutup if --}}
            </ul>     {{-- tutup daftar kontak --}}
        </div>     {{-- tutup kolom --}}
    </div>     {{-- tutup grid --}}

    <div class="container site-footer__bottom">     {{-- baris paling bawah footer --}}
        <span>&copy; {{ date('Y') }} Maison Céval. All rights reserved.</span>     {{-- date('Y') = tahun sekarang, otomatis ganti tiap tahun --}}
        <span>Pure Taste. Pure Class.</span>     {{-- slogan --}}

        {{-- link ke halaman admin: kalau sudah login ke dashboard, kalau belum ke login --}}
        @auth     {{-- kalau sudah login --}}
            <a href="/admin" class="site-footer__admin">Dashboard admin</a>     {{-- link ke dashboard admin --}}
        @else     {{-- kalau belum login --}}
            <a href="/login" class="site-footer__admin">Admin login</a>     {{-- link ke halaman login --}}
        @endauth     {{-- tutup @auth --}}
    </div>     {{-- tutup baris bawah --}}
</footer>     {{-- tutup footer --}}
