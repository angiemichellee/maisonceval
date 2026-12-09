@extends('layout.adminlayout')     {{-- pakai layout admin --}}

@section('title', $title)     {{-- judul tab dari AdminMenuController --}}

@section('content')     {{-- mulai isi halaman --}}
    <div class="admin-head">     {{-- bagian judul halaman --}}
        <div>     {{-- pembungkus teks judul --}}
            <h1 class="admin-title">Menu</h1>     {{-- judul --}}
            <p class="admin-head__sub">Semua produk yang ada di database. Klik Edit untuk mengubah harga, foto, atau status.</p>     {{-- teks penjelas --}}
        </div>     {{-- tutup pembungkus --}}
        <a href="/admin/menus/create" class="btn btn--small">Tambah menu</a>     {{-- tombol ke form tambah menu --}}
    </div>     {{-- tutup bagian judul --}}

    {{-- SEARCH: kata dikirim lewat URL -> /admin/menus?search=matcha --}}
    <form action="/admin/menus" method="GET" class="admin-search">     {{-- form GET ke /admin/menus, kata dicari dikirim sebagai ?search= --}}
        <label for="search" class="sr-only">Cari menu</label>     {{-- label untuk screen reader --}}
        <input type="text" id="search" name="search" value="{{ $search }}" placeholder="Cari nama menu, misalnya matcha">     {{-- kotak cari, tetap berisi kata yang terakhir dicari --}}
        <button type="submit" class="btn btn--small">Cari</button>     {{-- tombol cari --}}
        @if ($search != '')     {{-- kalau sedang mencari --}}
            <a href="/admin/menus" class="admin-link">Hapus pencarian</a>     {{-- link untuk reset pencarian --}}
        @endif     {{-- tutup if --}}
    </form>     {{-- tutup form --}}

    <div class="admin-card admin-card--flush">     {{-- kartu putih tanpa padding --}}
        <div class="admin-table-wrap">     {{-- pembungkus supaya tabel bisa di-scroll ke samping di HP --}}
            <table class="admin-table admin-table--menus">     {{-- tabel menu (di HP berubah jadi kartu, lihat CSS) --}}
                <thead>     {{-- kepala tabel --}}
                    <tr>     {{-- baris judul kolom --}}
                        <th>Menu</th>     {{-- kolom menu --}}
                        <th>Katalog</th>     {{-- kolom katalog --}}
                        <th>Kategori</th>     {{-- kolom kategori --}}
                        <th class="is-right">Harga</th>     {{-- kolom harga, rata kanan --}}
                        <th>Status</th>     {{-- kolom status --}}
                        <th><span class="sr-only">Aksi</span></th>     {{-- kolom aksi (judulnya cuma untuk screen reader) --}}
                    </tr>     {{-- tutup baris --}}
                </thead>     {{-- tutup kepala tabel --}}
                <tbody>     {{-- isi tabel --}}
                    @foreach ($menus as $menu)     {{-- loop menu di halaman ini (10 per halaman) --}}
                        @php
                            $menuCatalog = $catalogs->firstWhere('id', $menu->catalog_id);     // cari katalog milik menu ini
                            $menuCategory = $categories->firstWhere('id', $menu->category_id);     // cari kategori milik menu ini
                        @endphp     {{-- selesai blok PHP --}}
                        <tr>     {{-- satu baris per menu --}}
                            <td>     {{-- kolom menu --}}
                                <div class="admin-item">     {{-- foto kecil + nama --}}
                                    <img src="/{{ $menu->image }}" alt="" class="admin-thumb">     {{-- thumbnail foto menu --}}
                                    <div>     {{-- pembungkus nama --}}
                                        <strong class="admin-item__name">{{ $menu->name }}</strong>     {{-- nama menu --}}
                                        <small>/menu/{{ $menu->slug }}</small>     {{-- alamat halaman menu di website --}}
                                    </div>     {{-- tutup pembungkus nama --}}
                                </div>     {{-- tutup admin-item --}}
                            </td>     {{-- tutup kolom menu --}}
                            <td><span class="admin-dot" style="--dot: {{ $menuCatalog->color }}"></span>{{ $menuCatalog->name }}</td>     {{-- titik warna + nama katalog --}}
                            <td>{{ $menuCategory->name }}</td>     {{-- nama kategori --}}
                            <td class="is-right admin-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>     {{-- harga format Rp 185.000 --}}
                            <td>     {{-- kolom status --}}
                                @if ($menu->is_available)     {{-- kalau menu tampil --}}
                                    <span class="status status--on">Tampil</span>     {{-- label hijau --}}
                                @else     {{-- kalau disembunyikan --}}
                                    <span class="status status--off">Disembunyikan</span>     {{-- label abu-abu --}}
                                @endif     {{-- tutup if --}}
                            </td>     {{-- tutup kolom status --}}
                            <td>     {{-- kolom aksi --}}
                                <div class="admin-actions">     {{-- pembungkus tombol aksi --}}
                                    <a href="/admin/menus/{{ $menu->id }}/edit" class="btn btn--small btn--ghost">Edit</a>     {{-- tombol ke form edit menu ini --}}
                                    <form action="/admin/menus/{{ $menu->id }}" method="POST" onsubmit="return confirm('Yakin hapus menu ini?')">     {{-- form hapus; confirm() = muncul popup konfirmasi dulu --}}
                                        @csrf     {{-- token CSRF --}}
                                        @method('DELETE')     {{-- HTML cuma kenal GET/POST, ini bikin Laravel membacanya sebagai DELETE --}}
                                        <button type="submit" class="admin-delete">Hapus</button>     {{-- tombol hapus --}}
                                    </form>     {{-- tutup form hapus --}}
                                </div>     {{-- tutup pembungkus aksi --}}
                            </td>     {{-- tutup kolom aksi --}}
                        </tr>     {{-- tutup baris --}}
                    @endforeach     {{-- selesai loop --}}
                </tbody>     {{-- tutup isi tabel --}}
            </table>     {{-- tutup tabel --}}
        </div>     {{-- tutup pembungkus scroll --}}

        @if ($menus->isEmpty())     {{-- kalau tidak ada menu --}}
            @if ($search != '')     {{-- karena pencarian tidak ketemu --}}
                <p class="admin-empty">Tidak ada menu dengan nama "{{ $search }}". Coba kata lain.</p>     {{-- pesan tidak ketemu --}}
            @else     {{-- karena database masih kosong --}}
                <p class="admin-empty">Belum ada menu. <a href="/admin/menus/create">Tambah menu pertama</a>.</p>     {{-- pesan kosong + link tambah menu --}}
            @endif     {{-- tutup if dalam --}}
        @endif     {{-- tutup if luar --}}
    </div>     {{-- tutup kartu --}}

    {{-- tombol halaman: ‹ 1 2 › --}}
    <div class="pagination-wrap">     {{-- pembungkus tombol halaman --}}
        {{ $menus->links() }}     {{-- tombol pagination otomatis dari paginate(10) --}}
    </div>     {{-- tutup pembungkus --}}
@endsection     {{-- selesai isi halaman --}}
