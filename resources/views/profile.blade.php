@extends('layouts.dashboard')
@section('title', 'Profil Saya')
@section('content')
<div class="card" style="max-width: 720px"><div class="card-body">
    <form method="POST" action="{{ route('profile.update') }}" class="row g-3">
        @csrf @method('PUT')
        <div class="col-md-6"><label class="form-label">Nama</label><input class="form-control" name="name" value="{{ old('name', $user->name) }}" required></div>
        <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
        <div class="col-md-6"><label class="form-label">Telepon</label><input class="form-control" name="phone" value="{{ old('phone', $user->phone) }}"></div>
        @if ($user->role === 'petani')
            <div class="col-md-6"><label class="form-label">Nama usaha tani</label><input class="form-control" name="farm_name" value="{{ old('farm_name', $user->farm_name) }}"></div>
            <div class="col-12"><label class="form-label">Lokasi lahan</label><input class="form-control" name="farm_location" value="{{ old('farm_location', $user->farm_location) }}"></div>
        @endif
        <div class="col-12"><label class="form-label">Tentang saya</label><textarea class="form-control" name="bio" rows="3">{{ old('bio', $user->bio) }}</textarea></div>
        <div class="col-md-6"><label class="form-label">Password baru (opsional)</label><input class="form-control" type="password" name="password"></div>
        <div class="col-md-6"><label class="form-label">Ulangi password baru</label><input class="form-control" type="password" name="password_confirmation"></div>
        <div class="col-12"><button class="btn btn-agro">Simpan</button></div>
    </form>
</div></div>
@endsection
