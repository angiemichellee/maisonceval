@extends('layout.adminlayout')     {{-- pakai layout admin (tanpa sidebar karena belum login) --}}

@section('title', 'Login Admin · Maison Céval')

@section('content')
    <div class="login">
        <div class="login__brand">
            <img src="/images/logo-light.png" alt="Maison Céval" width="584" height="613">
        </div>

        <div class="login__panel">
            <h1 class="login__title">Login admin</h1>
            <p class="login__lead">Kelola menu, harga, dan foto produk Maison Céval.</p>

            <form action="/login" method="POST" class="admin-form">     {{-- form dikirim ke POST /login (AuthController@login) --}}
                @csrf     {{-- token CSRF wajib di form POST --}}

                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username" autofocus>     {{-- old('username') = isi lagi username yang tadi diketik kalau login gagal --}}
                    @error('username') <p class="form-error">{{ $message }}</p> @enderror     {{-- kalau ada error di username, tampilkan pesannya --}}
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" autocomplete="current-password">
                    @error('password') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn login__submit">Login</button>
            </form>

            <a href="/" class="login__back">Kembali ke website</a>
        </div>
    </div>
@endsection
