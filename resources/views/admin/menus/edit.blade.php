@extends('layout.adminlayout')

@section('title', $title)

@section('content')
    <div class="admin-head">
        <h1 class="admin-title">Edit Menu: {{ $menu->name }}</h1>
        <a href="/admin/menus" class="btn btn--small btn--ghost">Kembali</a>
    </div>

    <form action="/admin/menus/{{ $menu->id }}" method="POST" enctype="multipart/form-data" class="admin-form">
        @csrf
        @method('PUT')

        <label for="name">Nama menu</label>
        <input type="text" id="name" name="name" value="{{ old('name', $menu->name) }}">
        @error('name') <p class="form-error">{{ $message }}</p> @enderror

        <label for="slug">Slug (untuk URL, huruf kecil pakai tanda -)</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $menu->slug) }}">
        @error('slug') <p class="form-error">{{ $message }}</p> @enderror

        <label for="catalog_id">Katalog</label>
        <select id="catalog_id" name="catalog_id">
            @foreach ($catalogs as $catalog)
                <option value="{{ $catalog->id }}" {{ old('catalog_id', $menu->catalog_id) == $catalog->id ? 'selected' : '' }}>{{ $catalog->name }}</option>
            @endforeach
        </select>
        @error('catalog_id') <p class="form-error">{{ $message }}</p> @enderror

        <label for="category_id">Kategori</label>
        <select id="category_id" name="category_id">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $menu->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="form-error">{{ $message }}</p> @enderror

        <label for="price">Harga (Rp, tanpa titik)</label>
        <input type="number" id="price" name="price" value="{{ old('price', $menu->price) }}">
        @error('price') <p class="form-error">{{ $message }}</p> @enderror

        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="4">{{ old('description', $menu->description) }}</textarea>
        @error('description') <p class="form-error">{{ $message }}</p> @enderror

        <label for="includes">Termasuk (opsional)</label>
        <input type="text" id="includes" name="includes" value="{{ old('includes', $menu->includes) }}">
        @error('includes') <p class="form-error">{{ $message }}</p> @enderror

        <label for="is_available">Tampilkan di website?</label>
        <select id="is_available" name="is_available">
            <option value="1" {{ old('is_available', $menu->is_available) == 1 ? 'selected' : '' }}>Ya, tampilkan</option>
            <option value="0" {{ old('is_available', $menu->is_available) == 0 ? 'selected' : '' }}>Tidak, sembunyikan</option>
        </select>
        @error('is_available') <p class="form-error">{{ $message }}</p> @enderror

        <label>Foto sekarang</label>
        <img src="/{{ $menu->image }}" alt="{{ $menu->name }}" class="admin-preview">

        <label for="image">Ganti foto (kosongkan kalau tidak diganti)</label>
        <input type="file" id="image" name="image" accept="image/*">
        @error('image') <p class="form-error">{{ $message }}</p> @enderror

        <button type="submit" class="btn">Simpan perubahan</button>
    </form>
@endsection
