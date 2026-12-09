@extends('layout.adminlayout')     {{-- pakai layout admin --}}

@section('title', $title)     {{-- judul tab dari AdminMenuController --}}

@section('content')     {{-- mulai isi halaman --}}
    <div class="admin-head">     {{-- bagian judul --}}
        <div>     {{-- pembungkus teks --}}
            <a href="/admin/menus" class="admin-back">Kembali ke daftar menu</a>     {{-- link kembali ke daftar menu --}}
            <h1 class="admin-title">Edit {{ $menu->name }}</h1>     {{-- judul + nama menu yang diedit --}}
        </div>     {{-- tutup pembungkus --}}
        <a href="/menu/{{ $menu->slug }}" target="_blank" class="admin-link">Lihat di website</a>     {{-- buka halaman menu ini di website (tab baru) --}}
    </div>     {{-- tutup bagian judul --}}

    <form action="/admin/menus/{{ $menu->id }}" method="POST" enctype="multipart/form-data" class="admin-form admin-form--split">     {{-- form dikirim ke /admin/menus/{id}; enctype wajib untuk upload file --}}
        @csrf     {{-- token CSRF wajib --}}
        @method('PUT')     {{-- ubah method jadi PUT (sesuai route update) --}}

        <section class="admin-card admin-form__main">     {{-- kartu kiri: info menu --}}
            <h2 class="admin-card__title">Informasi menu</h2>     {{-- judul kartu --}}

            <div class="field">     {{-- field nama --}}
                <label for="name">Nama menu</label>     {{-- label --}}
                <input type="text" id="name" name="name" value="{{ old('name', $menu->name) }}">     {{-- old('name', $menu->name) = isi yang tadi diketik, kalau tidak ada pakai data lama --}}
                @error('name') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error nama --}}
            </div>     {{-- tutup field --}}

            <div class="field">     {{-- field slug --}}
                <label for="slug">Slug</label>     {{-- label --}}
                <input type="text" id="slug" name="slug" value="{{ old('slug', $menu->slug) }}">     {{-- slug lama --}}
                <p class="field__hint">Dipakai di alamat halaman: /menu/slug. Huruf kecil, pisahkan kata dengan tanda -.</p>     {{-- petunjuk slug --}}
                @error('slug') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error slug --}}
            </div>     {{-- tutup field --}}

            <div class="field">     {{-- field deskripsi --}}
                <label for="description">Deskripsi</label>     {{-- label --}}
                <textarea id="description" name="description" rows="5">{{ old('description', $menu->description) }}</textarea>     {{-- deskripsi lama di dalam textarea --}}
                @error('description') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error deskripsi --}}
            </div>     {{-- tutup field --}}

            <div class="field">     {{-- field includes --}}
                <label for="includes">Termasuk <span class="field__optional">(opsional)</span></label>     {{-- label + opsional --}}
                <input type="text" id="includes" name="includes" value="{{ old('includes', $menu->includes) }}">     {{-- includes lama --}}
                @error('includes') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error includes --}}
            </div>     {{-- tutup field --}}
        </section>     {{-- tutup kartu kiri --}}

        <div class="admin-form__side">     {{-- kolom kanan --}}
            <section class="admin-card">     {{-- kartu katalog & harga --}}
                <h2 class="admin-card__title">Katalog & harga</h2>     {{-- judul kartu --}}

                <div class="field">     {{-- field katalog --}}
                    <label for="catalog_id">Katalog</label>     {{-- label --}}
                    <select id="catalog_id" name="catalog_id">     {{-- dropdown katalog --}}
                        @foreach ($catalogs as $catalog)     {{-- loop semua katalog --}}
                            <option value="{{ $catalog->id }}" {{ old('catalog_id', $menu->catalog_id) == $catalog->id ? 'selected' : '' }}>{{ $catalog->name }}</option>     {{-- selected kalau id katalog sama dengan katalog menu ini --}}
                        @endforeach     {{-- selesai loop --}}
                    </select>     {{-- tutup dropdown --}}
                    @error('catalog_id') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error --}}
                </div>     {{-- tutup field --}}

                <div class="field">     {{-- field kategori --}}
                    <label for="category_id">Kategori</label>     {{-- label --}}
                    <select id="category_id" name="category_id">     {{-- dropdown kategori --}}
                        @foreach ($categories as $category)     {{-- loop semua kategori --}}
                            <option value="{{ $category->id }}" {{ old('category_id', $menu->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>     {{-- selected kalau sama dengan kategori menu ini --}}
                        @endforeach     {{-- selesai loop --}}
                    </select>     {{-- tutup dropdown --}}
                    @error('category_id') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error --}}
                </div>     {{-- tutup field --}}

                <div class="field">     {{-- field harga --}}
                    <label for="price">Harga (Rp)</label>     {{-- label --}}
                    <input type="number" id="price" name="price" value="{{ old('price', $menu->price) }}">     {{-- harga lama --}}
                    <p class="field__hint">Angka saja, tanpa titik.</p>     {{-- petunjuk --}}
                    @error('price') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error --}}
                </div>     {{-- tutup field --}}

                <div class="field">     {{-- field status --}}
                    <label for="is_available">Status</label>     {{-- label --}}
                    <select id="is_available" name="is_available">     {{-- dropdown status --}}
                        <option value="1" {{ old('is_available', $menu->is_available) == 1 ? 'selected' : '' }}>Tampil di website</option>     {{-- terpilih kalau statusnya 1 --}}
                        <option value="0" {{ old('is_available', $menu->is_available) == 0 ? 'selected' : '' }}>Disembunyikan</option>     {{-- terpilih kalau statusnya 0 --}}
                    </select>     {{-- tutup dropdown --}}
                    @error('is_available') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error --}}
                </div>     {{-- tutup field --}}
            </section>     {{-- tutup kartu --}}

            <section class="admin-card">     {{-- kartu foto --}}
                <h2 class="admin-card__title">Foto</h2>     {{-- judul kartu --}}

                <img src="/{{ $menu->image }}" alt="{{ $menu->name }}" class="admin-preview">     {{-- preview foto yang sekarang --}}

                <div class="field">     {{-- field ganti foto --}}
                    <label for="image">Ganti foto <span class="field__optional">(opsional)</span></label>     {{-- label + opsional --}}
                    <input type="file" id="image" name="image" accept="image/*">     {{-- input file gambar --}}
                    <p class="field__hint">Kosongkan kalau fotonya tidak diganti. Maksimal 2 MB.</p>     {{-- petunjuk --}}
                    @error('image') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error foto --}}
                </div>     {{-- tutup field --}}
            </section>     {{-- tutup kartu foto --}}
        </div>     {{-- tutup kolom kanan --}}

        <div class="admin-form__actions">     {{-- baris tombol --}}
            <button type="submit" class="btn">Simpan perubahan</button>     {{-- tombol simpan perubahan --}}
            <a href="/admin/menus" class="btn btn--ghost">Batal</a>     {{-- tombol batal --}}
        </div>     {{-- tutup baris tombol --}}
    </form>     {{-- tutup form --}}
@endsection     {{-- selesai isi halaman --}}
