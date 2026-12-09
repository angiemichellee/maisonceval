{{-- "How to order" section --}}
<section class="section order-steps" id="ordering">     {{-- section How to order; id="ordering" tujuan tombol Order now --}}
    <div class="container">     {{-- pembungkus lebar konten --}}
        <div class="section-head section-head--center">     {{-- judul section, rata tengah --}}
            <p class="eyebrow eyebrow--center">Ordering</p>     {{-- teks kecil di atas judul --}}
            <h2 class="section-title">How to order</h2>     {{-- judul section --}}
            <p class="section-lead">Everything is baked to order, so we ask you to order ahead.</p>     {{-- teks penjelas --}}
        </div>     {{-- tutup judul section --}}

        <ol class="steps">     {{-- daftar langkah bernomor --}}
            <li class="step" data-reveal>     {{-- langkah 1; data-reveal = muncul pelan saat di-scroll --}}
                <span class="step__num">01</span>     {{-- nomor langkah --}}
                <h3>Choose your cake</h3>     {{-- judul langkah --}}
                <p>Browse our catalogs or the full menu and pick your favourite cakes and flavours.</p>     {{-- penjelasan langkah --}}
            </li>     {{-- tutup langkah 1 --}}
            <li class="step" data-reveal>     {{-- langkah 2 --}}
                <span class="step__num">02</span>     {{-- nomor langkah --}}
                <h3>Send us a message</h3>     {{-- judul langkah --}}
                <p>Tell us what you'd like, how many, and the date you need it via {{ $contact->orderChannel() }}.</p>     {{-- orderChannel() = WhatsApp atau Instagram, tergantung data kontak --}}
            </li>     {{-- tutup langkah 2 --}}
            <li class="step" data-reveal>     {{-- langkah 3 --}}
                <span class="step__num">03</span>     {{-- nomor langkah --}}
                <h3>We bake it for you</h3>     {{-- judul langkah --}}
                <p>We confirm your order and prepare it fresh, beautifully boxed and ready to enjoy or give.</p>     {{-- penjelasan langkah --}}
            </li>     {{-- tutup langkah 3 --}}
        </ol>     {{-- tutup daftar langkah --}}

        <div class="order-steps__cta">     {{-- tombol order di bawah --}}
            <a href="{{ $contact->orderUrl() }}" class="btn" target="_blank" rel="noopener">Order via {{ $contact->orderChannel() }}</a>     {{-- link order dari model Contact, dibuka di tab baru --}}
        </div>     {{-- tutup tombol --}}
    </div>     {{-- tutup container --}}
</section>     {{-- tutup section --}}
