@extends('layouts.app')

@section('title', 'Login')

@section('content')
<h2>Login</h2>
<p class="auth-sub">Masuk untuk mengelola data biodata mahasiswa.</p>

@if (session('gagal'))
    <p class="success" style="background:#fef2f2;border-color:#fecaca;color:#b91c1c">{{ session('gagal') }}</p>
@endif

<form method="POST" action="/login">
    @csrf

    <label for="email">Email</label>
    <input type="email" id="email" name="email" placeholder="email@contoh.com" value="{{ old('email') }}">
    @error('email') <small>{{ $message }}</small> @enderror

    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="Masukkan password">
    @error('password') <small>{{ $message }}</small> @enderror

    <div class="form-actions">
        <button type="submit" style="width:100%">Masuk</button>
    </div>
</form>
@endsection
