@extends('layout.adminlayout')     {{-- pakai layout admin --}}

@section('title', $title)

@section('content')
    <div class="admin-head">
        <div>
            <a href="/admin/menus" class="admin-back">Kembali ke daftar menu</a>
            <h1 class="admin-title">Edit {{ $menu->name }}</h1>
        </div>
        <a href="/menu/{{ $menu->slug }}" target="_blank" class="admin-link">Lihat di website</a>
    </div>

    <form action="/admin/menus/{{ $menu->id }}" method="POST" enctype="multipart/form-data" class="admin-form admin-form--split">     {{-- form dikirim ke /admin/menus/{id}; enctype wajib untuk upload file --}}
        @csrf     {{-- token CSRF wajib --}}
        @method('PUT')     {{-- ubah method jadi PUT (sesuai route update) --}}

        <section class="admin-card admin-form__main">
            <h2 class="admin-card__title">Informasi menu</h2>

            <div class="field">
                <label for="name">Nama menu</label>
                <input type="text" id="name" name="name" value="{{ old('name', $menu->name) }}">     {{-- old('name', $menu->name) = isi yang tadi diketik, kalau tidak ada pakai data lama --}}
                @error('name') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error nama --}}
            </div>

            <div class="field">
                <label for="slug">Slug</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $menu->slug) }}">
                <p class="field__hint">Dipakai di alamat halaman: /menu/slug. Huruf kecil, pisahkan kata dengan tanda -.</p>
                @error('slug') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="5">{{ old('description', $menu->description) }}</textarea>
                @error('description') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="includes">Termasuk <span class="field__optional">(opsional)</span></label>
                <input type="text" id="includes" name="includes" value="{{ old('includes', $menu->includes) }}">
                @error('includes') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </section>

        <div class="admin-form__side">
            <section class="admin-card">
                <h2 class="admin-card__title">Katalog & harga</h2>

                <div class="field">
                    <label for="catalog_id">Katalog</label>
                    <select id="catalog_id" name="catalog_id">
                        @foreach ($catalogs as $catalog)     {{-- loop semua katalog --}}
                            <option value="{{ $catalog->id }}" {{ old('catalog_id', $menu->catalog_id) == $catalog->id ? 'selected' : '' }}>{{ $catalog->name }}</option>     {{-- selected kalau id katalog sama dengan katalog menu ini --}}
                        @endforeach
                    </select>
                    @error('catalog_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id">
                        @foreach ($categories as $category)     {{-- loop semua kategori --}}
                            <option value="{{ $category->id }}" {{ old('category_id', $menu->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>     {{-- selected kalau sama dengan kategori menu ini --}}
                        @endforeach
                    </select>
                    @error('category_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="price">Harga (Rp)</label>
                    <input type="number" id="price" name="price" value="{{ old('price', $menu->price) }}">
                    <p class="field__hint">Angka saja, tanpa titik.</p>
                    @error('price') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="is_available">Status</label>
                    <select id="is_available" name="is_available">
                        <option value="1" {{ old('is_available', $menu->is_available) == 1 ? 'selected' : '' }}>Tampil di website</option>     {{-- terpilih kalau statusnya 1 --}}
                        <option value="0" {{ old('is_available', $menu->is_available) == 0 ? 'selected' : '' }}>Disembunyikan</option>     {{-- terpilih kalau statusnya 0 --}}
                    </select>
                    @error('is_available') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </section>

            <section class="admin-card">
                <h2 class="admin-card__title">Foto</h2>

                <img src="/{{ $menu->image }}" alt="{{ $menu->name }}" class="admin-preview">

                <div class="field">
                    <label for="image">Ganti foto <span class="field__optional">(opsional)</span></label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <p class="field__hint">Kosongkan kalau fotonya tidak diganti. Maksimal 2 MB.</p>
                    @error('image') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </section>
        </div>

        <div class="admin-form__actions">
            <button type="submit" class="btn">Simpan perubahan</button>
            <a href="/admin/menus" class="btn btn--ghost">Batal</a>
        </div>
    </form>
@endsection
