@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="container">
    <div class="auth">
        <aside class="auth-side">
            <div><h2>Bergabung dengan AGROMARKET</h2><p class="mb-0">Belanja hasil panen, atau pasarkan hasil pertanian Anda sendiri.</p></div>
            <img src="{{ asset('images/hero.svg') }}" alt="">
        </aside>
        <div class="auth-form">
        <h1 class="h4 fw-bold text-agro">Buat Akun</h1>
        <form method="POST" action="{{ route('register') }}" class="row g-3">
            @csrf
            <div class="col-12"><label class="form-label" for="role">Daftar sebagai</label>
                <select class="form-select" name="role" id="role">
                    <option value="pembeli" @selected(old('role') === 'pembeli')>Pembeli</option>
                    <option value="petani" @selected(old('role') === 'petani')>Petani / Penjual</option>
                </select>
            </div>
            <div class="col-md-6"><label class="form-label">Nama lengkap</label><input class="form-control" name="name" value="{{ old('name') }}" required></div>
            <div class="col-md-6"><label class="form-label">Nomor telepon</label><input class="form-control" name="phone" value="{{ old('phone') }}" required></div>
            <div class="col-12"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required></div>
            <div class="col-md-6 farmer-only"><label class="form-label">Nama usaha tani</label><input class="form-control" name="farm_name" value="{{ old('farm_name') }}"></div>
            <div class="col-md-6 farmer-only"><label class="form-label">Lokasi lahan</label><input class="form-control" name="farm_location" value="{{ old('farm_location') }}"></div>
            <div class="col-md-6"><label class="form-label">Password (min. 8)</label><input class="form-control" type="password" name="password" required></div>
            <div class="col-md-6"><label class="form-label">Ulangi password</label><input class="form-control" type="password" name="password_confirmation" required></div>
            <div class="col-12 d-grid"><button class="btn btn-agro btn-lg">Daftar</button></div>
        </form>
        </div>
    </div>
</div>
@endsection
