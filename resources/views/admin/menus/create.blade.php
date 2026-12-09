@extends('layout.adminlayout')     {{-- pakai layout admin --}}

@section('title', $title)     {{-- judul tab dari AdminMenuController --}}

@section('content')     {{-- mulai isi halaman --}}
    <div class="admin-head">     {{-- bagian judul --}}
        <div>     {{-- pembungkus teks --}}
            <a href="/admin/menus" class="admin-back">Kembali ke daftar menu</a>     {{-- link kembali ke daftar menu --}}
            <h1 class="admin-title">Tambah menu</h1>     {{-- judul halaman --}}
        </div>     {{-- tutup pembungkus --}}
    </div>     {{-- tutup bagian judul --}}

    {{-- enctype wajib untuk upload file --}}
    <form action="/admin/menus" method="POST" enctype="multipart/form-data" class="admin-form admin-form--split">     {{-- form dikirim ke POST /admin/menus (fungsi store) --}}
        @csrf     {{-- token CSRF wajib --}}

        <section class="admin-card admin-form__main">     {{-- kartu kiri: info menu --}}
            <h2 class="admin-card__title">Informasi menu</h2>     {{-- judul kartu --}}

            <div class="field">     {{-- field nama --}}
                <label for="name">Nama menu</label>     {{-- label --}}
                <input type="text" id="name" name="name" value="{{ old('name') }}">     {{-- old('name') = isi lagi yang tadi diketik kalau validasi gagal --}}
                @error('name') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error kalau nama salah --}}
            </div>     {{-- tutup field --}}

            <div class="field">     {{-- field slug --}}
                <label for="slug">Slug</label>     {{-- label --}}
                <input type="text" id="slug" name="slug" value="{{ old('slug') }}" placeholder="strawberry-cheesecake">     {{-- placeholder = contoh isi (teks abu-abu) --}}
                <p class="field__hint">Dipakai di alamat halaman: /menu/slug. Huruf kecil, pisahkan kata dengan tanda -.</p>     {{-- petunjuk cara isi slug --}}
                @error('slug') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error slug --}}
            </div>     {{-- tutup field --}}

            <div class="field">     {{-- field deskripsi --}}
                <label for="description">Deskripsi</label>     {{-- label --}}
                <textarea id="description" name="description" rows="5">{{ old('description') }}</textarea>     {{-- kotak teks besar 5 baris --}}
                @error('description') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error deskripsi --}}
            </div>     {{-- tutup field --}}

            <div class="field">     {{-- field includes --}}
                <label for="includes">Termasuk <span class="field__optional">(opsional)</span></label>     {{-- label + tulisan opsional --}}
                <input type="text" id="includes" name="includes" value="{{ old('includes') }}" placeholder="Topper, kartu ucapan & pita">     {{-- kotak isi includes --}}
                @error('includes') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error includes --}}
            </div>     {{-- tutup field --}}
        </section>     {{-- tutup kartu kiri --}}

        <div class="admin-form__side">     {{-- kolom kanan --}}
            <section class="admin-card">     {{-- kartu katalog & harga --}}
                <h2 class="admin-card__title">Katalog & harga</h2>     {{-- judul kartu --}}

                <div class="field">     {{-- field katalog --}}
                    <label for="catalog_id">Katalog</label>     {{-- label --}}
                    <select id="catalog_id" name="catalog_id">     {{-- dropdown katalog --}}
                        @foreach ($catalogs as $catalog)     {{-- loop semua katalog jadi pilihan --}}
                            <option value="{{ $catalog->id }}" {{ old('catalog_id') == $catalog->id ? 'selected' : '' }}>{{ $catalog->name }}</option>     {{-- value = id katalog; selected kalau sama dengan pilihan sebelumnya --}}
                        @endforeach     {{-- selesai loop --}}
                    </select>     {{-- tutup dropdown --}}
                    @error('catalog_id') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error katalog --}}
                </div>     {{-- tutup field --}}

                <div class="field">     {{-- field kategori --}}
                    <label for="category_id">Kategori</label>     {{-- label --}}
                    <select id="category_id" name="category_id">     {{-- dropdown kategori --}}
                        @foreach ($categories as $category)     {{-- loop semua kategori jadi pilihan --}}
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>     {{-- value = id kategori --}}
                        @endforeach     {{-- selesai loop --}}
                    </select>     {{-- tutup dropdown --}}
                    @error('category_id') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error kategori --}}
                </div>     {{-- tutup field --}}

                <div class="field">     {{-- field harga --}}
                    <label for="price">Harga (Rp)</label>     {{-- label --}}
                    <input type="number" id="price" name="price" value="{{ old('price') }}" placeholder="185000">     {{-- input angka saja --}}
                    <p class="field__hint">Angka saja, tanpa titik.</p>     {{-- petunjuk --}}
                    @error('price') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error harga --}}
                </div>     {{-- tutup field --}}

                <div class="field">     {{-- field status --}}
                    <label for="is_available">Status</label>     {{-- label --}}
                    <select id="is_available" name="is_available">     {{-- dropdown status --}}
                        <option value="1" {{ old('is_available') == '0' ? '' : 'selected' }}>Tampil di website</option>     {{-- default terpilih "Tampil" kecuali sebelumnya memilih 0 --}}
                        <option value="0" {{ old('is_available') == '0' ? 'selected' : '' }}>Disembunyikan</option>     {{-- pilihan sembunyi --}}
                    </select>     {{-- tutup dropdown --}}
                    @error('is_available') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error status --}}
                </div>     {{-- tutup field --}}
            </section>     {{-- tutup kartu --}}

            <section class="admin-card">     {{-- kartu foto --}}
                <h2 class="admin-card__title">Foto</h2>     {{-- judul kartu --}}

                <div class="field">     {{-- field foto --}}
                    <label for="image">Pilih foto</label>     {{-- label --}}
                    <input type="file" id="image" name="image" accept="image/*">     {{-- input file, accept="image/*" = cuma bisa pilih gambar --}}
                    <p class="field__hint">JPG atau PNG, maksimal 2 MB. Foto persegi paling bagus.</p>     {{-- petunjuk ukuran foto --}}
                    @error('image') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error foto --}}
                </div>     {{-- tutup field --}}
            </section>     {{-- tutup kartu foto --}}
        </div>     {{-- tutup kolom kanan --}}

        <div class="admin-form__actions">     {{-- baris tombol --}}
            <button type="submit" class="btn">Simpan menu</button>     {{-- tombol simpan (submit form) --}}
            <a href="/admin/menus" class="btn btn--ghost">Batal</a>     {{-- tombol batal, balik ke daftar --}}
        </div>     {{-- tutup baris tombol --}}
    </form>     {{-- tutup form --}}
@endsection     {{-- selesai isi halaman --}}
