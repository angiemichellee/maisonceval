@extends('layout.adminlayout')     {{-- pakai layout admin --}}

@section('title', $title)

@section('content')
    <div class="admin-head">
        <div>
            <h1 class="admin-title">Menu</h1>
            <p class="admin-head__sub">Semua produk yang ada di database. Klik Edit untuk mengubah harga, foto, atau status.</p>
        </div>
        <a href="/admin/menus/create" class="btn btn--small">Tambah menu</a>
    </div>

    {{-- SEARCH: kata dikirim lewat URL -> /admin/menus?search=matcha --}}
    <form action="/admin/menus" method="GET" class="admin-search">     {{-- form GET ke /admin/menus, kata dicari dikirim sebagai ?search= --}}
        <label for="search" class="sr-only">Cari menu</label>
        <input type="text" id="search" name="search" value="{{ $search }}" placeholder="Cari nama menu, misalnya matcha">
        <button type="submit" class="btn btn--small">Cari</button>
        @if ($search != '')     {{-- kalau sedang mencari --}}
            <a href="/admin/menus" class="admin-link">Hapus pencarian</a>
        @endif
    </form>

    <div class="admin-card admin-card--flush">
        <div class="admin-table-wrap">
            <table class="admin-table admin-table--menus">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Katalog</th>
                        <th>Kategori</th>
                        <th class="is-right">Harga</th>
                        <th>Status</th>
                        <th><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($menus as $menu)     {{-- loop menu di halaman ini (10 per halaman) --}}
                        @php
                            $menuCatalog = $catalogs->firstWhere('id', $menu->catalog_id);     // cari katalog milik menu ini
                            $menuCategory = $categories->firstWhere('id', $menu->category_id);     // cari kategori milik menu ini
                        @endphp
                        <tr>
                            <td>
                                <div class="admin-item">
                                    <img src="/{{ $menu->image }}" alt="" class="admin-thumb">
                                    <div>
                                        <strong class="admin-item__name">{{ $menu->name }}</strong>
                                        <small>/menu/{{ $menu->slug }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="admin-dot" style="--dot: {{ $menuCatalog->color }}"></span>{{ $menuCatalog->name }}</td>
                            <td>{{ $menuCategory->name }}</td>
                            <td class="is-right admin-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>     {{-- harga format Rp 185.000 --}}
                            <td>
                                @if ($menu->is_available)     {{-- kalau menu tampil --}}
                                    <span class="status status--on">Tampil</span>
                                @else
                                    <span class="status status--off">Disembunyikan</span>
                                @endif
                            </td>
                            <td>
                                <div class="admin-actions">
                                    <a href="/admin/menus/{{ $menu->id }}/edit" class="btn btn--small btn--ghost">Edit</a>
                                    <form action="/admin/menus/{{ $menu->id }}" method="POST" onsubmit="return confirm('Yakin hapus menu ini?')">     {{-- form hapus; confirm() = muncul popup konfirmasi dulu --}}
                                        @csrf     {{-- token CSRF --}}
                                        @method('DELETE')     {{-- HTML cuma kenal GET/POST, ini bikin Laravel membacanya sebagai DELETE --}}
                                        <button type="submit" class="admin-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($menus->isEmpty())     {{-- kalau tidak ada menu --}}
            @if ($search != '')     {{-- karena pencarian tidak ketemu --}}
                <p class="admin-empty">Tidak ada menu dengan nama "{{ $search }}". Coba kata lain.</p>
            @else
                <p class="admin-empty">Belum ada menu. <a href="/admin/menus/create">Tambah menu pertama</a>.</p>
            @endif
        @endif
    </div>

    {{-- tombol halaman: ‹ 1 2 › --}}
    <div class="pagination-wrap">
        {{ $menus->links() }}     {{-- tombol pagination otomatis dari paginate(10) --}}
    </div>
@endsection
