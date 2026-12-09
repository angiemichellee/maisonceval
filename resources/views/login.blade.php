@extends('layout.adminlayout')     {{-- pakai layout admin (tanpa sidebar karena belum login) --}}

@section('title', 'Login Admin · Maison Céval')     {{-- judul tab browser --}}

@section('content')     {{-- mulai isi halaman --}}
    <div class="login">     {{-- halaman login 2 kolom --}}
        <div class="login__brand">     {{-- kolom kiri: logo --}}
            <img src="/images/logo-light.png" alt="Maison Céval" width="584" height="613">     {{-- logo versi terang --}}
        </div>     {{-- tutup kolom logo --}}

        <div class="login__panel">     {{-- kolom kanan: form --}}
            <h1 class="login__title">Login admin</h1>     {{-- judul --}}
            <p class="login__lead">Kelola menu, harga, dan foto produk Maison Céval.</p>     {{-- teks penjelas --}}

            <form action="/login" method="POST" class="admin-form">     {{-- form dikirim ke POST /login (AuthController@login) --}}
                @csrf     {{-- token CSRF wajib di form POST --}}

                <div class="field">     {{-- satu field --}}
                    <label for="username">Username</label>     {{-- label username --}}
                    <input type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username" autofocus>     {{-- old('username') = isi lagi username yang tadi diketik kalau login gagal --}}
                    @error('username') <p class="form-error">{{ $message }}</p> @enderror     {{-- kalau ada error di username, tampilkan pesannya --}}
                </div>     {{-- tutup field --}}

                <div class="field">     {{-- satu field --}}
                    <label for="password">Password</label>     {{-- label password --}}
                    <input type="password" id="password" name="password" autocomplete="current-password">     {{-- kotak password (hurufnya disembunyikan) --}}
                    @error('password') <p class="form-error">{{ $message }}</p> @enderror     {{-- pesan error password --}}
                </div>     {{-- tutup field --}}

                <button type="submit" class="btn login__submit">Login</button>     {{-- tombol login --}}
            </form>     {{-- tutup form --}}

            <a href="/" class="login__back">Kembali ke website</a>     {{-- link balik ke website --}}
        </div>     {{-- tutup kolom form --}}
    </div>     {{-- tutup halaman login --}}
@endsection     {{-- selesai isi halaman --}}
