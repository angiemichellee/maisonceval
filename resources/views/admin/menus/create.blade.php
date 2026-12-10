@extends('layout.adminlayout')     {{-- pakai layout admin --}}

@section('title', $title)

@section('content')
    <div class="admin-head">
        <div>
            <a href="/admin/menus" class="admin-back">Kembali ke daftar menu</a>
            <h1 class="admin-title">Tambah menu</h1>
        </div>
    </div>

    {{-- enctype wajib untuk upload file --}}
    <form action="/admin/menus" method="POST" enctype="multipart/form-data" class="admin-form admin-form--split">     {{-- form dikirim ke POST /admin/menus (fungsi store) --}}
        @csrf     {{-- token CSRF wajib --}}

        <section class="admin-card admin-form__main">
            <h2 class="admin-card__title">Informasi menu</h2>

            <div class="field">
                <label for="name">Nama menu</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}">     {{-- old('name') = isi lagi yang tadi diketik kalau validasi gagal --}}
                @error('name') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error kalau nama salah --}}
            </div>

            <div class="field">
                <label for="slug">Slug</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug') }}" placeholder="strawberry-cheesecake">
                <p class="field__hint">Dipakai di alamat halaman: /menu/slug. Huruf kecil, pisahkan kata dengan tanda -.</p>
                @error('slug') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="5">{{ old('description') }}</textarea>
                @error('description') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="includes">Termasuk <span class="field__optional">(opsional)</span></label>
                <input type="text" id="includes" name="includes" value="{{ old('includes') }}" placeholder="Topper, kartu ucapan & pita">
                @error('includes') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </section>

        <div class="admin-form__side">
            <section class="admin-card">
                <h2 class="admin-card__title">Katalog & harga</h2>

                <div class="field">
                    <label for="catalog_id">Katalog</label>
                    <select id="catalog_id" name="catalog_id">
                        @foreach ($catalogs as $catalog)     {{-- loop semua katalog jadi pilihan --}}
                            <option value="{{ $catalog->id }}" {{ old('catalog_id') == $catalog->id ? 'selected' : '' }}>{{ $catalog->name }}</option>     {{-- value = id katalog; selected kalau sama dengan pilihan sebelumnya --}}
                        @endforeach
                    </select>
                    @error('catalog_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id">
                        @foreach ($categories as $category)     {{-- loop semua kategori jadi pilihan --}}
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>     {{-- value = id kategori --}}
                        @endforeach
                    </select>
                    @error('category_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="price">Harga (Rp)</label>
                    <input type="number" id="price" name="price" value="{{ old('price') }}" placeholder="185000">
                    <p class="field__hint">Angka saja, tanpa titik.</p>
                    @error('price') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="is_available">Status</label>
                    <select id="is_available" name="is_available">
                        <option value="1" {{ old('is_available') == '0' ? '' : 'selected' }}>Tampil di website</option>     {{-- default terpilih "Tampil" kecuali sebelumnya memilih 0 --}}
                        <option value="0" {{ old('is_available') == '0' ? 'selected' : '' }}>Disembunyikan</option>     {{-- pilihan sembunyi --}}
                    </select>
                    @error('is_available') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </section>

            <section class="admin-card">
                <h2 class="admin-card__title">Foto</h2>

                <div class="field">
                    <label for="image">Pilih foto</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <p class="field__hint">JPG atau PNG, maksimal 2 MB. Foto persegi paling bagus.</p>
                    @error('image') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </section>
        </div>

        <div class="admin-form__actions">
            <button type="submit" class="btn">Simpan menu</button>
            <a href="/admin/menus" class="btn btn--ghost">Batal</a>
        </div>
    </form>
@endsection
