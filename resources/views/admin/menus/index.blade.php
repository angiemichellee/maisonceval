@extends('layout.adminlayout')

@section('title', $title)

@section('content')
    <div class="admin-head">
        <h1 class="admin-title">Kelola Menu</h1>
        <a href="/admin/menus/create" class="btn btn--small">+ Tambah menu</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Katalog</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($menus as $menu)
                    @php
                        $menuCatalog = $catalogs->firstWhere('id', $menu->catalog_id);
                        $menuCategory = $categories->firstWhere('id', $menu->category_id);
                    @endphp
                    <tr>
                        <td><img src="/{{ $menu->image }}" alt="{{ $menu->name }}" class="admin-thumb"></td>
                        <td>
                            <strong>{{ $menu->name }}</strong><br>
                            <small>/menu/{{ $menu->slug }}</small>
                        </td>
                        <td>{{ $menuCatalog->name }}</td>
                        <td>{{ $menuCategory->name }}</td>
                        <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td>{{ $menu->is_available ? 'Tampil' : 'Disembunyikan' }}</td>
                        <td>
                            <div class="admin-actions">
                                <a href="/admin/menus/{{ $menu->id }}/edit" class="btn btn--small btn--ghost">Edit</a>
                                <form action="/admin/menus/{{ $menu->id }}" method="POST" onsubmit="return confirm('Yakin hapus menu ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--small btn--danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($menus->isEmpty())
        <p class="empty-state">Belum ada menu.</p>
    @endif

    {{-- tombol halaman: ‹ 1 2 › --}}
    <div class="pagination-wrap">
        {{ $menus->links() }}
    </div>
@endsection
