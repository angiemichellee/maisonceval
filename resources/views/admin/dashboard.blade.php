@extends('layout.adminlayout')     {{-- pakai layout admin (ada sidebar) --}}

@section('title', $title)     {{-- judul tab dari AdminController --}}

@section('content')     {{-- mulai isi halaman --}}
    <div class="admin-head">     {{-- bagian judul halaman --}}
        <div>     {{-- pembungkus teks judul --}}
            <h1 class="admin-title">Halo, {{ auth()->user()->name }}</h1>     {{-- sapa admin yang login pakai namanya --}}
            <p class="admin-head__sub">Ringkasan menu yang ada di website.</p>     {{-- teks penjelas --}}
        </div>     {{-- tutup pembungkus teks --}}
        <a href="/admin/menus/create" class="btn btn--small">Tambah menu</a>     {{-- tombol pintas ke form tambah menu --}}
    </div>     {{-- tutup bagian judul --}}

    {{-- angka ringkasan --}}
    <dl class="admin-stats">     {{-- kotak angka ringkasan (4 kolom) --}}
        <div>     {{-- kotak 1 --}}
            <dt>Total menu</dt>     {{-- label --}}
            <dd>{{ $totalMenus }}</dd>     {{-- jumlah semua menu --}}
        </div>     {{-- tutup kotak 1 --}}
        <div>     {{-- kotak 2 --}}
            <dt>Tampil di website</dt>     {{-- label --}}
            <dd>{{ $shownMenus }}</dd>     {{-- jumlah menu yang tampil di website --}}
        </div>     {{-- tutup kotak 2 --}}
        <div>     {{-- kotak 3 --}}
            <dt>Katalog</dt>     {{-- label --}}
            <dd>{{ $catalogs->count() }}</dd>     {{-- jumlah katalog --}}
        </div>     {{-- tutup kotak 3 --}}
        <div>     {{-- kotak 4 --}}
            <dt>Kategori</dt>     {{-- label --}}
            <dd>{{ $categories->count() }}</dd>     {{-- jumlah kategori --}}
        </div>     {{-- tutup kotak 4 --}}
    </dl>     {{-- tutup ringkasan --}}

    <section class="admin-card">     {{-- kartu putih berisi tabel katalog --}}
        <div class="admin-card__head">     {{-- judul kartu --}}
            <h2 class="admin-card__title">Katalog</h2>     {{-- judul --}}
            <a href="/admin/catalogs" class="admin-link">Kelola katalog</a>     {{-- link ke halaman kelola katalog --}}
        </div>     {{-- tutup judul kartu --}}
        <table class="admin-table">     {{-- tabel katalog --}}
            <thead>     {{-- kepala tabel --}}
                <tr>     {{-- baris judul kolom --}}
                    <th>Nama katalog</th>     {{-- kolom nama --}}
                    <th>Menu tampil</th>     {{-- kolom jumlah menu tampil --}}
                    <th>Status</th>     {{-- kolom status --}}
                </tr>     {{-- tutup baris --}}
            </thead>     {{-- tutup kepala tabel --}}
            <tbody>     {{-- isi tabel --}}
                @foreach ($catalogs as $catalog)     {{-- loop semua katalog --}}
                    <tr>     {{-- satu baris per katalog --}}
                        <td><span class="admin-dot" style="--dot: {{ $catalog->color }}"></span>{{ $catalog->name }}</td>     {{-- titik warna katalog (--dot) + nama katalog --}}
                        <td>{{ $catalog->countMenus() }}</td>     {{-- jumlah menu tampil dari countMenus() di model Catalog --}}
                        <td>     {{-- kolom status --}}
                            @if ($catalog->is_active)     {{-- kalau katalog aktif --}}
                                <span class="status status--on">Aktif</span>     {{-- label hijau --}}
                            @else     {{-- kalau tidak aktif --}}
                                <span class="status status--off">Disembunyikan</span>     {{-- label abu-abu --}}
                            @endif     {{-- tutup if --}}
                        </td>     {{-- tutup kolom status --}}
                    </tr>     {{-- tutup baris --}}
                @endforeach     {{-- selesai loop --}}
            </tbody>     {{-- tutup isi tabel --}}
        </table>     {{-- tutup tabel --}}
    </section>     {{-- tutup kartu --}}
@endsection     {{-- selesai isi halaman --}}
