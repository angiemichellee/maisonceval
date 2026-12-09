// Maison Céval: small progressive enhancements (the site works without JS).
(function () {     // IIFE: fungsi yang langsung jalan, supaya variabel di dalamnya tidak bocor ke global
    var root = document.documentElement;     // root = elemen <html>

    // Mobile navigation
    var toggle = document.querySelector('[data-nav-toggle]');     // cari tombol hamburger (atribut data-nav-toggle)
    if (toggle) {     // kalau tombolnya ada di halaman
        toggle.addEventListener('click', function () {     // saat tombol hamburger diklik
            var open = root.classList.toggle('nav-open');     // tambah/hapus class nav-open di <html>; hasilnya true kalau menu jadi terbuka
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');     // info untuk screen reader: menu terbuka atau tertutup
        });     // tutup event klik
        // Close the mobile menu after a link is tapped (e.g. "Catalog" or "Order now").
        document.querySelectorAll('#site-nav a').forEach(function (link) {     // ambil semua link di dalam navbar
            link.addEventListener('click', function () {     // saat salah satu link diklik
                root.classList.remove('nav-open');     // tutup menu
                toggle.setAttribute('aria-expanded', 'false');     // update info screen reader
            });     // tutup event klik link
        });     // tutup forEach
        document.addEventListener('keydown', function (e) {     // dengarkan tombol keyboard
            if (e.key === 'Escape' && root.classList.contains('nav-open')) {     // kalau tekan Escape dan menu sedang terbuka
                root.classList.remove('nav-open');     // tutup menu
                toggle.setAttribute('aria-expanded', 'false');     // update info screen reader
                toggle.focus();     // kembalikan fokus ke tombol hamburger
            }     // tutup if
        });     // tutup event keydown
    }     // tutup if toggle

    // Header shadow once the page scrolls
    var header = document.querySelector('[data-header]');     // cari header (atribut data-header)
    if (header) {     // kalau header ada
        var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };     // kasih class is-scrolled kalau halaman sudah di-scroll lebih dari 8px
        onScroll();     // cek sekali waktu halaman pertama dibuka
        window.addEventListener('scroll', onScroll, { passive: true });     // cek lagi setiap kali scroll; passive = tidak menghambat scroll
    }     // tutup if header

    // Fade elements in as they enter the viewport
    var items = document.querySelectorAll('[data-reveal]');     // ambil semua elemen yang punya atribut data-reveal
    if (!('IntersectionObserver' in window)) {     // kalau browser tidak mendukung IntersectionObserver (browser lama)
        items.forEach(function (el) { el.classList.add('is-visible'); });     // langsung tampilkan semua elemen
        return;     // berhenti di sini
    }     // tutup if
    var observer = new IntersectionObserver(function (entries) {     // observer = pengamat elemen yang masuk ke layar
        entries.forEach(function (entry) {     // cek tiap elemen yang berubah posisinya
            if (entry.isIntersecting) {     // kalau elemen sudah masuk layar
                entry.target.classList.add('is-visible');     // tambah class is-visible, CSS yang bikin muncul pelan
                observer.unobserve(entry.target);     // berhenti mengamati elemen ini (animasi cukup sekali)
            }     // tutup if
        });     // tutup forEach
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });     // rootMargin & threshold = elemen dianggap masuk kalau sudah terlihat sekitar 8%
    items.forEach(function (el, i) {     // untuk tiap elemen reveal
        el.style.transitionDelay = (i % 4) * 70 + 'ms';     // kasih jeda 0/70/140/210ms supaya kartu muncul bergantian
        observer.observe(el);     // mulai amati elemen ini
    });     // tutup forEach
})();     // tutup dan langsung jalankan IIFE
