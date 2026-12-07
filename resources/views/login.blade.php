@extends('layout.adminlayout')

@section('title', 'Login Admin · Maison Céval')

@section('content')
    <div class="login">
        <div class="login__brand">
            <img src="/images/logo-light.png" alt="Maison Céval" width="584" height="613">
        </div>

        <div class="login__panel">
            <h1 class="login__title">Login admin</h1>
            <p class="login__lead">Kelola menu, harga, dan foto produk Maison Céval.</p>

            <form action="/login" method="POST" class="admin-form">
                @csrf

                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username" autofocus>
                    @error('username') <p class="form-error">{{ $message }}</p> @enderror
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
