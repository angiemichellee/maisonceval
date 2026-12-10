@extends('layout.adminlayout')     {{-- pakai layout admin (ada sidebar) --}}

@section('title', $title)

@section('content')
    <div class="admin-head">
        <div>
            <h1 class="admin-title">Halo, {{ auth()->user()->name }}</h1>     {{-- sapa admin yang login pakai namanya --}}
            <p class="admin-head__sub">Ringkasan menu yang ada di website.</p>
        </div>
        <a href="/admin/menus/create" class="btn btn--small">Tambah menu</a>
    </div>

    {{-- angka ringkasan --}}
    <dl class="admin-stats">
        <div>
            <dt>Total menu</dt>
            <dd>{{ $totalMenus }}</dd>
        </div>
        <div>
            <dt>Tampil di website</dt>
            <dd>{{ $shownMenus }}</dd>
        </div>
        <div>
            <dt>Katalog</dt>
            <dd>{{ $catalogs->count() }}</dd>
        </div>
        <div>
            <dt>Kategori</dt>
            <dd>{{ $categories->count() }}</dd>
        </div>
    </dl>

    <section class="admin-card">
        <div class="admin-card__head">
            <h2 class="admin-card__title">Katalog</h2>
            <a href="/admin/catalogs" class="admin-link">Kelola katalog</a>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nama katalog</th>
                    <th>Menu tampil</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($catalogs as $catalog)     {{-- loop semua katalog --}}
                    <tr>
                        <td><span class="admin-dot" style="--dot: {{ $catalog->color }}"></span>{{ $catalog->name }}</td>
                        <td>{{ $catalog->countMenus() }}</td>     {{-- jumlah menu tampil dari countMenus() di model Catalog --}}
                        <td>
                            @if ($catalog->is_active)     {{-- kalau katalog aktif --}}
                                <span class="status status--on">Aktif</span>
                            @else
                                <span class="status status--off">Disembunyikan</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection
