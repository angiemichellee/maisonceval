@extends('layout.adminlayout')     {{-- pakai layout admin --}}

@section('title', $title)

@section('content')
    <div class="admin-head">
        <div>
            <a href="/admin/catalogs" class="admin-back">Kembali ke daftar katalog</a>
            <h1 class="admin-title">Edit {{ $catalog->name }}</h1>
        </div>
        <a href="/catalog/{{ $catalog->slug }}" target="_blank" class="admin-link">Lihat di website</a>
    </div>

    <form action="/admin/catalogs/{{ $catalog->id }}" method="POST" enctype="multipart/form-data" class="admin-form admin-form--split">     {{-- form dikirim ke /admin/catalogs/{id}; enctype wajib untuk upload file --}}
        @csrf     {{-- token CSRF wajib --}}
        @method('PUT')     {{-- ubah method jadi PUT (sesuai route update) --}}

        <section class="admin-card admin-form__main">
            <h2 class="admin-card__title">Informasi katalog</h2>

            <div class="field">
                <label for="name">Nama katalog</label>
                <input type="text" id="name" name="name" value="{{ old('name', $catalog->name) }}">     {{-- isi yang tadi diketik, kalau tidak ada pakai nama lama --}}
                @error('name') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error nama --}}
            </div>

            <div class="field">
                <label for="slug">Slug</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $catalog->slug) }}">
                <p class="field__hint">Dipakai di alamat halaman: /catalog/slug. Huruf kecil, pisahkan kata dengan tanda -.</p>
                @error('slug') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="tagline">Tagline <span class="field__optional">(opsional)</span></label>
                <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $catalog->tagline) }}">
                @error('tagline') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="description">Deskripsi <span class="field__optional">(opsional)</span></label>
                <textarea id="description" name="description" rows="5">{{ old('description', $catalog->description) }}</textarea>
                @error('description') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </section>

        <div class="admin-form__side">
            <section class="admin-card">
                <h2 class="admin-card__title">Tampilan</h2>

                <div class="field">
                    <label for="color">Warna banner</label>
                    <input type="color" id="color" name="color" value="{{ old('color', $catalog->color) }}">
                    @error('color') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="is_seasonal">Jenis</label>
                    <select id="is_seasonal" name="is_seasonal">
                        <option value="0" {{ old('is_seasonal', $catalog->is_seasonal) == 0 ? 'selected' : '' }}>Sepanjang tahun</option>     {{-- terpilih kalau is_seasonal = 0 --}}
                        <option value="1" {{ old('is_seasonal', $catalog->is_seasonal) == 1 ? 'selected' : '' }}>Musiman (banner dengan lampu)</option>     {{-- terpilih kalau is_seasonal = 1 --}}
                    </select>
                    @error('is_seasonal') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="is_active">Status</label>
                    <select id="is_active" name="is_active">
                        <option value="1" {{ old('is_active', $catalog->is_active) == 1 ? 'selected' : '' }}>Tampil di website</option>     {{-- terpilih kalau is_active = 1 --}}
                        <option value="0" {{ old('is_active', $catalog->is_active) == 0 ? 'selected' : '' }}>Disembunyikan</option>     {{-- terpilih kalau is_active = 0 --}}
                    </select>
                    <p class="field__hint">Kalau disembunyikan, semua menu di katalog ini ikut hilang dari website.</p>
                    @error('is_active') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </section>

            <section class="admin-card">
                <h2 class="admin-card__title">Foto sampul</h2>

                <img src="/{{ $catalog->image }}" alt="{{ $catalog->name }}" class="admin-preview admin-preview--tall">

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
            <a href="/admin/catalogs" class="btn btn--ghost">Batal</a>
        </div>
    </form>
@endsection
