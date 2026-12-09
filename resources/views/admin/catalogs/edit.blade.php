@extends('layout.adminlayout')     {{-- pakai layout admin --}}

@section('title', $title)     {{-- judul tab dari AdminCatalogController --}}

@section('content')     {{-- mulai isi halaman --}}
    <div class="admin-head">     {{-- bagian judul --}}
        <div>     {{-- pembungkus teks --}}
            <a href="/admin/catalogs" class="admin-back">Kembali ke daftar katalog</a>     {{-- link kembali ke daftar katalog --}}
            <h1 class="admin-title">Edit {{ $catalog->name }}</h1>     {{-- judul + nama katalog yang diedit --}}
        </div>     {{-- tutup pembungkus --}}
        <a href="/catalog/{{ $catalog->slug }}" target="_blank" class="admin-link">Lihat di website</a>     {{-- buka halaman katalog ini di website (tab baru) --}}
    </div>     {{-- tutup bagian judul --}}

    <form action="/admin/catalogs/{{ $catalog->id }}" method="POST" enctype="multipart/form-data" class="admin-form admin-form--split">     {{-- form dikirim ke /admin/catalogs/{id}; enctype wajib untuk upload file --}}
        @csrf     {{-- token CSRF wajib --}}
        @method('PUT')     {{-- ubah method jadi PUT (sesuai route update) --}}

        <section class="admin-card admin-form__main">     {{-- kartu kiri: info katalog --}}
            <h2 class="admin-card__title">Informasi katalog</h2>     {{-- judul kartu --}}

            <div class="field">     {{-- field nama --}}
                <label for="name">Nama katalog</label>     {{-- label --}}
                <input type="text" id="name" name="name" value="{{ old('name', $catalog->name) }}">     {{-- isi yang tadi diketik, kalau tidak ada pakai nama lama --}}
                @error('name') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error nama --}}
            </div>     {{-- tutup field --}}

            <div class="field">     {{-- field slug --}}
                <label for="slug">Slug</label>     {{-- label --}}
                <input type="text" id="slug" name="slug" value="{{ old('slug', $catalog->slug) }}">     {{-- slug lama --}}
                <p class="field__hint">Dipakai di alamat halaman: /catalog/slug. Huruf kecil, pisahkan kata dengan tanda -.</p>     {{-- petunjuk --}}
                @error('slug') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error slug --}}
            </div>     {{-- tutup field --}}

            <div class="field">     {{-- field tagline --}}
                <label for="tagline">Tagline <span class="field__optional">(opsional)</span></label>     {{-- label + opsional --}}
                <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $catalog->tagline) }}">     {{-- tagline lama --}}
                @error('tagline') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error --}}
            </div>     {{-- tutup field --}}

            <div class="field">     {{-- field deskripsi --}}
                <label for="description">Deskripsi <span class="field__optional">(opsional)</span></label>     {{-- label + opsional --}}
                <textarea id="description" name="description" rows="5">{{ old('description', $catalog->description) }}</textarea>     {{-- deskripsi lama di dalam textarea --}}
                @error('description') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error --}}
            </div>     {{-- tutup field --}}
        </section>     {{-- tutup kartu kiri --}}

        <div class="admin-form__side">     {{-- kolom kanan --}}
            <section class="admin-card">     {{-- kartu tampilan --}}
                <h2 class="admin-card__title">Tampilan</h2>     {{-- judul kartu --}}

                <div class="field">     {{-- field warna --}}
                    <label for="color">Warna banner</label>     {{-- label --}}
                    <input type="color" id="color" name="color" value="{{ old('color', $catalog->color) }}">     {{-- pemilih warna, isinya warna lama --}}
                    @error('color') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error warna --}}
                </div>     {{-- tutup field --}}

                <div class="field">     {{-- field jenis --}}
                    <label for="is_seasonal">Jenis</label>     {{-- label --}}
                    <select id="is_seasonal" name="is_seasonal">     {{-- dropdown jenis --}}
                        <option value="0" {{ old('is_seasonal', $catalog->is_seasonal) == 0 ? 'selected' : '' }}>Sepanjang tahun</option>     {{-- terpilih kalau is_seasonal = 0 --}}
                        <option value="1" {{ old('is_seasonal', $catalog->is_seasonal) == 1 ? 'selected' : '' }}>Musiman (banner dengan lampu)</option>     {{-- terpilih kalau is_seasonal = 1 --}}
                    </select>     {{-- tutup dropdown --}}
                    @error('is_seasonal') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error --}}
                </div>     {{-- tutup field --}}

                <div class="field">     {{-- field status --}}
                    <label for="is_active">Status</label>     {{-- label --}}
                    <select id="is_active" name="is_active">     {{-- dropdown status --}}
                        <option value="1" {{ old('is_active', $catalog->is_active) == 1 ? 'selected' : '' }}>Tampil di website</option>     {{-- terpilih kalau is_active = 1 --}}
                        <option value="0" {{ old('is_active', $catalog->is_active) == 0 ? 'selected' : '' }}>Disembunyikan</option>     {{-- terpilih kalau is_active = 0 --}}
                    </select>     {{-- tutup dropdown --}}
                    <p class="field__hint">Kalau disembunyikan, semua menu di katalog ini ikut hilang dari website.</p>     {{-- petunjuk efek kalau disembunyikan --}}
                    @error('is_active') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error --}}
                </div>     {{-- tutup field --}}
            </section>     {{-- tutup kartu tampilan --}}

            <section class="admin-card">     {{-- kartu foto sampul --}}
                <h2 class="admin-card__title">Foto sampul</h2>     {{-- judul kartu --}}

                <img src="/{{ $catalog->image }}" alt="{{ $catalog->name }}" class="admin-preview admin-preview--tall">     {{-- preview foto sampul sekarang --}}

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
            <a href="/admin/catalogs" class="btn btn--ghost">Batal</a>     {{-- tombol batal --}}
        </div>     {{-- tutup baris tombol --}}
    </form>     {{-- tutup form --}}
@endsection     {{-- selesai isi halaman --}}
