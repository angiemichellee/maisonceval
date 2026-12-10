@extends('layout.adminlayout')     {{-- pakai layout admin --}}

@section('title', $title)

@section('content')
    <div class="admin-head">
        <div>
            <h1 class="admin-title">Katalog</h1>
            <p class="admin-head__sub">Kelompok menu di website, misalnya Everyday Menu dan Christmas Collection.</p>
        </div>
        <a href="/admin/catalogs/create" class="btn btn--small">Tambah katalog</a>
    </div>

    <div class="admin-card admin-card--flush">
        <div class="admin-table-wrap">
            <table class="admin-table admin-table--menus">
                <thead>
                    <tr>
                        <th>Katalog</th>
                        <th>Jenis</th>
                        <th>Jumlah menu</th>
                        <th>Status</th>
                        <th><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($catalogs as $catalog)     {{-- loop semua katalog --}}
                        <tr>
                            <td>
                                <div class="admin-item">
                                    <img src="/{{ $catalog->image }}" alt="" class="admin-thumb">
                                    <div>
                                        <strong class="admin-item__name"><span class="admin-dot" style="--dot: {{ $catalog->color }}"></span>{{ $catalog->name }}</strong>
                                        <small>/catalog/{{ $catalog->slug }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $catalog->is_seasonal ? 'Musiman' : 'Sepanjang tahun' }}</td>     {{-- jenis katalog: musiman atau sepanjang tahun --}}
                            <td>{{ $menus->where('catalog_id', $catalog->id)->count() }} menu</td>     {{-- hitung menu yang catalog_id-nya sama dengan katalog ini --}}
                            <td>
                                @if ($catalog->is_active)     {{-- kalau aktif --}}
                                    <span class="status status--on">Tampil</span>
                                @else
                                    <span class="status status--off">Disembunyikan</span>
                                @endif
                            </td>
                            <td>
                                <div class="admin-actions">
                                    <a href="/admin/catalogs/{{ $catalog->id }}/edit" class="btn btn--small btn--ghost">Edit</a>
                                    <form action="/admin/catalogs/{{ $catalog->id }}" method="POST" onsubmit="return confirm('Yakin hapus katalog ini?')">     {{-- form hapus + popup konfirmasi --}}
                                        @csrf     {{-- token CSRF --}}
                                        @method('DELETE')     {{-- dibaca Laravel sebagai DELETE --}}
                                        <button type="submit" class="admin-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($catalogs->isEmpty())     {{-- kalau belum ada katalog sama sekali --}}
            <p class="admin-empty">Belum ada katalog. <a href="/admin/catalogs/create">Tambah katalog pertama</a>.</p>
        @endif
    </div>
@endsection
