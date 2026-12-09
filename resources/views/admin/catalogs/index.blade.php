@extends('layout.adminlayout')     {{-- pakai layout admin --}}

@section('title', $title)     {{-- judul tab dari AdminCatalogController --}}

@section('content')     {{-- mulai isi halaman --}}
    <div class="admin-head">     {{-- bagian judul --}}
        <div>     {{-- pembungkus teks --}}
            <h1 class="admin-title">Katalog</h1>     {{-- judul --}}
            <p class="admin-head__sub">Kelompok menu di website, misalnya Everyday Menu dan Christmas Collection.</p>     {{-- teks penjelas --}}
        </div>     {{-- tutup pembungkus --}}
        <a href="/admin/catalogs/create" class="btn btn--small">Tambah katalog</a>     {{-- tombol ke form tambah katalog --}}
    </div>     {{-- tutup bagian judul --}}

    <div class="admin-card admin-card--flush">     {{-- kartu putih tanpa padding --}}
        <div class="admin-table-wrap">     {{-- pembungkus scroll samping di HP --}}
            <table class="admin-table admin-table--menus">     {{-- tabel katalog (pakai gaya tabel menu, jadi kartu di HP) --}}
                <thead>     {{-- kepala tabel --}}
                    <tr>     {{-- baris judul kolom --}}
                        <th>Katalog</th>     {{-- kolom katalog --}}
                        <th>Jenis</th>     {{-- kolom jenis --}}
                        <th>Jumlah menu</th>     {{-- kolom jumlah menu --}}
                        <th>Status</th>     {{-- kolom status --}}
                        <th><span class="sr-only">Aksi</span></th>     {{-- kolom aksi --}}
                    </tr>     {{-- tutup baris --}}
                </thead>     {{-- tutup kepala tabel --}}
                <tbody>     {{-- isi tabel --}}
                    @foreach ($catalogs as $catalog)     {{-- loop semua katalog --}}
                        <tr>     {{-- satu baris per katalog --}}
                            <td>     {{-- kolom katalog --}}
                                <div class="admin-item">     {{-- foto + nama --}}
                                    <img src="/{{ $catalog->image }}" alt="" class="admin-thumb">     {{-- thumbnail sampul --}}
                                    <div>     {{-- pembungkus nama --}}
                                        <strong class="admin-item__name"><span class="admin-dot" style="--dot: {{ $catalog->color }}"></span>{{ $catalog->name }}</strong>     {{-- titik warna + nama katalog --}}
                                        <small>/catalog/{{ $catalog->slug }}</small>     {{-- alamat halaman katalog di website --}}
                                    </div>     {{-- tutup pembungkus nama --}}
                                </div>     {{-- tutup admin-item --}}
                            </td>     {{-- tutup kolom katalog --}}
                            <td>{{ $catalog->is_seasonal ? 'Musiman' : 'Sepanjang tahun' }}</td>     {{-- jenis katalog: musiman atau sepanjang tahun --}}
                            <td>{{ $menus->where('catalog_id', $catalog->id)->count() }} menu</td>     {{-- hitung menu yang catalog_id-nya sama dengan katalog ini --}}
                            <td>     {{-- kolom status --}}
                                @if ($catalog->is_active)     {{-- kalau aktif --}}
                                    <span class="status status--on">Tampil</span>     {{-- label hijau --}}
                                @else     {{-- kalau disembunyikan --}}
                                    <span class="status status--off">Disembunyikan</span>     {{-- label abu-abu --}}
                                @endif     {{-- tutup if --}}
                            </td>     {{-- tutup kolom status --}}
                            <td>     {{-- kolom aksi --}}
                                <div class="admin-actions">     {{-- pembungkus tombol aksi --}}
                                    <a href="/admin/catalogs/{{ $catalog->id }}/edit" class="btn btn--small btn--ghost">Edit</a>     {{-- tombol ke form edit katalog --}}
                                    <form action="/admin/catalogs/{{ $catalog->id }}" method="POST" onsubmit="return confirm('Yakin hapus katalog ini?')">     {{-- form hapus + popup konfirmasi --}}
                                        @csrf     {{-- token CSRF --}}
                                        @method('DELETE')     {{-- dibaca Laravel sebagai DELETE --}}
                                        <button type="submit" class="admin-delete">Hapus</button>     {{-- tombol hapus --}}
                                    </form>     {{-- tutup form --}}
                                </div>     {{-- tutup pembungkus aksi --}}
                            </td>     {{-- tutup kolom aksi --}}
                        </tr>     {{-- tutup baris --}}
                    @endforeach     {{-- selesai loop --}}
                </tbody>     {{-- tutup isi tabel --}}
            </table>     {{-- tutup tabel --}}
        </div>     {{-- tutup pembungkus scroll --}}

        @if ($catalogs->isEmpty())     {{-- kalau belum ada katalog sama sekali --}}
            <p class="admin-empty">Belum ada katalog. <a href="/admin/catalogs/create">Tambah katalog pertama</a>.</p>     {{-- pesan kosong + link tambah --}}
        @endif     {{-- tutup if --}}
    </div>     {{-- tutup kartu --}}
@endsection     {{-- selesai isi halaman --}}
