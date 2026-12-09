@extends('layout.adminlayout')     {{-- pakai layout admin --}}

@section('title', $title)     {{-- judul tab dari AdminCatalogController --}}

@section('content')     {{-- mulai isi halaman --}}
    <div class="admin-head">     {{-- bagian judul --}}
        <div>     {{-- pembungkus teks --}}
            <a href="/admin/catalogs" class="admin-back">Kembali ke daftar katalog</a>     {{-- link kembali ke daftar katalog --}}
            <h1 class="admin-title">Tambah katalog</h1>     {{-- judul halaman --}}
        </div>     {{-- tutup pembungkus --}}
    </div>     {{-- tutup bagian judul --}}

    {{-- enctype wajib untuk upload file --}}
    <form action="/admin/catalogs" method="POST" enctype="multipart/form-data" class="admin-form admin-form--split">     {{-- form dikirim ke POST /admin/catalogs (fungsi store) --}}
        @csrf     {{-- token CSRF wajib --}}

        <section class="admin-card admin-form__main">     {{-- kartu kiri: info katalog --}}
            <h2 class="admin-card__title">Informasi katalog</h2>     {{-- judul kartu --}}

            <div class="field">     {{-- field nama --}}
                <label for="name">Nama katalog</label>     {{-- label --}}
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Halloween Collection">     {{-- old('name') = isi lagi kalau validasi gagal --}}
                @error('name') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error nama --}}
            </div>     {{-- tutup field --}}

            <div class="field">     {{-- field slug --}}
                <label for="slug">Slug</label>     {{-- label --}}
                <input type="text" id="slug" name="slug" value="{{ old('slug') }}" placeholder="halloween">     {{-- slug = nama katalog di URL --}}
                <p class="field__hint">Dipakai di alamat halaman: /catalog/slug. Huruf kecil, pisahkan kata dengan tanda -.</p>     {{-- petunjuk --}}
                @error('slug') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error slug --}}
            </div>     {{-- tutup field --}}

            <div class="field">     {{-- field tagline --}}
                <label for="tagline">Tagline <span class="field__optional">(opsional)</span></label>     {{-- label + opsional --}}
                <input type="text" id="tagline" name="tagline" value="{{ old('tagline') }}">     {{-- input tagline --}}
                <p class="field__hint">Satu kalimat pendek di kartu katalog.</p>     {{-- petunjuk --}}
                @error('tagline') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error --}}
            </div>     {{-- tutup field --}}

            <div class="field">     {{-- field deskripsi --}}
                <label for="description">Deskripsi <span class="field__optional">(opsional)</span></label>     {{-- label + opsional --}}
                <textarea id="description" name="description" rows="5">{{ old('description') }}</textarea>     {{-- kotak teks besar --}}
                @error('description') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error --}}
            </div>     {{-- tutup field --}}
        </section>     {{-- tutup kartu kiri --}}

        <div class="admin-form__side">     {{-- kolom kanan --}}
            <section class="admin-card">     {{-- kartu tampilan --}}
                <h2 class="admin-card__title">Tampilan</h2>     {{-- judul kartu --}}

                <div class="field">     {{-- field warna --}}
                    <label for="color">Warna banner</label>     {{-- label --}}
                    <input type="color" id="color" name="color" value="{{ old('color', '#64501B') }}">     {{-- pemilih warna; default #64501B (emas logo) --}}
                    @error('color') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error warna --}}
                </div>     {{-- tutup field --}}

                <div class="field">     {{-- field jenis --}}
                    <label for="is_seasonal">Jenis</label>     {{-- label --}}
                    <select id="is_seasonal" name="is_seasonal">     {{-- dropdown jenis --}}
                        <option value="0" {{ old('is_seasonal') == '1' ? '' : 'selected' }}>Sepanjang tahun</option>     {{-- default "Sepanjang tahun" kecuali sebelumnya pilih 1 --}}
                        <option value="1" {{ old('is_seasonal') == '1' ? 'selected' : '' }}>Musiman (banner dengan lampu)</option>     {{-- musiman = banner pakai efek lampu --}}
                    </select>     {{-- tutup dropdown --}}
                    @error('is_seasonal') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error --}}
                </div>     {{-- tutup field --}}

                <div class="field">     {{-- field status --}}
                    <label for="is_active">Status</label>     {{-- label --}}
                    <select id="is_active" name="is_active">     {{-- dropdown status --}}
                        <option value="1" {{ old('is_active') == '0' ? '' : 'selected' }}>Tampil di website</option>     {{-- default tampil --}}
                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Disembunyikan</option>     {{-- pilihan sembunyi --}}
                    </select>     {{-- tutup dropdown --}}
                    @error('is_active') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error --}}
                </div>     {{-- tutup field --}}
            </section>     {{-- tutup kartu tampilan --}}

            <section class="admin-card">     {{-- kartu foto sampul --}}
                <h2 class="admin-card__title">Foto sampul</h2>     {{-- judul kartu --}}

                <div class="field">     {{-- field foto --}}
                    <label for="image">Pilih foto</label>     {{-- label --}}
                    <input type="file" id="image" name="image" accept="image/*">     {{-- input file gambar --}}
                    <p class="field__hint">JPG atau PNG, maksimal 2 MB. Foto tegak (potret) paling bagus.</p>     {{-- petunjuk --}}
                    @error('image') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error foto --}}
                </div>     {{-- tutup field --}}
            </section>     {{-- tutup kartu foto --}}
        </div>     {{-- tutup kolom kanan --}}

        <div class="admin-form__actions">     {{-- baris tombol --}}
            <button type="submit" class="btn">Simpan katalog</button>     {{-- tombol simpan --}}
            <a href="/admin/catalogs" class="btn btn--ghost">Batal</a>     {{-- tombol batal --}}
        </div>     {{-- tutup baris tombol --}}
    </form>     {{-- tutup form --}}
@endsection     {{-- selesai isi halaman --}}
