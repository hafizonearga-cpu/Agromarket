@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="container">
    <div class="auth">
        <aside class="auth-side">
            <div><h2>Selamat datang kembali</h2><p class="mb-0">Masuk untuk memantau pesanan, mengelola panen, atau mengatur toko.</p></div>
            <img src="{{ asset('images/hero.svg') }}" alt="">
        </aside>
        <div class="auth-form">
        <h1 class="h4 fw-bold text-agro">Masuk ke AGROMARKET</h1>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label class="form-label mt-3" for="email">Email</label>
            <input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            <label class="form-label mt-3" for="password">Password</label>
            <input class="form-control" type="password" id="password" name="password" required>
            <div class="form-check mt-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Ingat saya</label></div>
            <div class="d-grid mt-3"><button class="btn btn-agro btn-lg">Login</button></div>
        </form>
        <p class="small mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
        </div>
    </div>
</div>
@endsection
