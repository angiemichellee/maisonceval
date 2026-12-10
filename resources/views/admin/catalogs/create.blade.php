@extends('layout.adminlayout')

@section('title', $title)

@section('content')
    <div class="admin-head">
        <div>
            <a href="/admin/catalogs" class="admin-back">Kembali ke daftar katalog</a>
            <h1 class="admin-title">Tambah katalog</h1>
        </div>
    </div>

   
    <form action="/admin/catalogs" method="POST" enctype="multipart/form-data" class="admin-form admin-form--split">     {{-- form dikirim ke POST /admin/catalogs (fungsi store) --}}
        @csrf     {{-- token CSRF wajib --}}

        <section class="admin-card admin-form__main">
            <h2 class="admin-card__title">Informasi katalog</h2>

            <div class="field">
                <label for="name">Nama katalog</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Halloween Collection">     {{-- old('name') = isi lagi kalau validasi gagal --}}
                @error('name') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error nama --}}
            </div>

            <div class="field">
                <label for="slug">Slug</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug') }}" placeholder="halloween">
                <p class="field__hint">Dipakai di alamat halaman: /catalog/slug. Huruf kecil, pisahkan kata dengan tanda -.</p>
                @error('slug') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="tagline">Tagline <span class="field__optional">(opsional)</span></label>
                <input type="text" id="tagline" name="tagline" value="{{ old('tagline') }}">
                <p class="field__hint">Satu kalimat pendek di kartu katalog.</p>
                @error('tagline') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="description">Deskripsi <span class="field__optional">(opsional)</span></label>
                <textarea id="description" name="description" rows="5">{{ old('description') }}</textarea>
                @error('description') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </section>

        <div class="admin-form__side">
            <section class="admin-card">
                <h2 class="admin-card__title">Tampilan</h2>

                <div class="field">
                    <label for="color">Warna banner</label>
                    <input type="color" id="color" name="color" value="{{ old('color', '#64501B') }}">
                    @error('color') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="is_seasonal">Jenis</label>
                    <select id="is_seasonal" name="is_seasonal">
                        <option value="0" {{ old('is_seasonal') == '1' ? '' : 'selected' }}>Sepanjang tahun</option>     {{-- default "Sepanjang tahun" kecuali sebelumnya pilih 1 --}}
                        <option value="1" {{ old('is_seasonal') == '1' ? 'selected' : '' }}>Musiman (banner dengan lampu)</option>     {{-- musiman = banner pakai efek lampu --}}
                    </select>
                    @error('is_seasonal') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="is_active">Status</label>
                    <select id="is_active" name="is_active">
                        <option value="1" {{ old('is_active') == '0' ? '' : 'selected' }}>Tampil di website</option>     {{-- default tampil --}}
                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Disembunyikan</option>     {{-- pilihan sembunyi --}}
                    </select>
                    @error('is_active') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </section>

            <section class="admin-card">
                <h2 class="admin-card__title">Foto sampul</h2>

                <div class="field">
                    <label for="image">Pilih foto</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <p class="field__hint">JPG atau PNG, maksimal 2 MB. Foto tegak (potret) paling bagus.</p>
                    @error('image') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </section>
        </div>

        <div class="admin-form__actions">
            <button type="submit" class="btn">Simpan katalog</button>
            <a href="/admin/catalogs" class="btn btn--ghost">Batal</a>
        </div>
    </form>
@endsection
