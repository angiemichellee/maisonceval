@extends('layout.adminlayout')

@section('title', 'Login Admin · Maison Céval')

@section('content')
    <div class="login-box">
        <h1 class="admin-title">Login Admin</h1>
        <p class="login-box__lead">Masuk untuk mengelola menu Maison Céval.</p>

        <form action="/login" method="POST" class="admin-form">
            @csrf

            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username" autofocus>
            @error('username') <p class="form-error">{{ $message }}</p> @enderror

            <label for="password">Password</label>
            <input type="password" id="password" name="password">
            @error('password') <p class="form-error">{{ $message }}</p> @enderror

            <button type="submit" class="btn">Login</button>
        </form>
    </div>
@endsection
