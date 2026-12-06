@extends('layout.adminlayout')

@section('title', $title)

@section('content')
    <div class="admin-head">
        <h1 class="admin-title">Halo, {{ auth()->user()->name }}</h1>
        <a href="/admin/menus/create" class="btn btn--small">+ Tambah menu</a>
    </div>

    <div class="admin-stats">
        <div class="admin-stat">
            <span class="admin-stat__num">{{ $totalMenus }}</span>
            <span class="admin-stat__label">Total menu</span>
        </div>
        <div class="admin-stat">
            <span class="admin-stat__num">{{ $shownMenus }}</span>
            <span class="admin-stat__label">Tampil di website</span>
        </div>
        <div class="admin-stat">
            <span class="admin-stat__num">{{ $catalogs->count() }}</span>
            <span class="admin-stat__label">Katalog</span>
        </div>
        <div class="admin-stat">
            <span class="admin-stat__num">{{ $categories->count() }}</span>
            <span class="admin-stat__label">Kategori</span>
        </div>
    </div>

    <h2 class="admin-subtitle">Menu per katalog</h2>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Katalog</th>
                    <th>Jumlah menu tampil</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($catalogs as $catalog)
                    <tr>
                        <td>{{ $catalog->name }}</td>
                        <td>{{ $catalog->countMenus() }}</td>
                        <td>{{ $catalog->is_active ? 'Aktif' : 'Disembunyikan' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="admin-links">
        <a href="/admin/menus" class="btn btn--ghost">Kelola menu</a>
    </p>
@endsection
