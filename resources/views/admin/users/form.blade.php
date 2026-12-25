@extends('layouts.dashboard')
@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('content')
<div class="card" style="max-width: 720px"><div class="card-body">
    <form method="POST" class="row g-3" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf
        @if ($user->exists) @method('PUT') @endif
        <div class="col-md-6"><label class="form-label">Nama</label><input class="form-control" name="name" value="{{ old('name', $user->name) }}" required></div>
        <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
        <div class="col-md-6"><label class="form-label">Role</label>
            <select class="form-select" name="role">
                @foreach (['pembeli', 'petani', 'admin'] as $r)
                    <option value="{{ $r }}" @selected(old('role', $user->role) === $r)>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6"><label class="form-label">Telepon</label><input class="form-control" name="phone" value="{{ old('phone', $user->phone) }}"></div>
        <div class="col-md-6"><label class="form-label">Nama usaha tani (petani)</label><input class="form-control" name="farm_name" value="{{ old('farm_name', $user->farm_name) }}"></div>
        <div class="col-md-6"><label class="form-label">Lokasi lahan (petani)</label><input class="form-control" name="farm_location" value="{{ old('farm_location', $user->farm_location) }}"></div>
        <div class="col-12"><label class="form-label">Password {{ $user->exists ? '(kosongkan jika tidak diganti)' : '' }}</label><input class="form-control" type="password" name="password"></div>
        <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $user->is_active))><label class="form-check-label" for="is_active">Akun aktif</label></div></div>
        <div class="col-12"><button class="btn btn-agro">Simpan</button> <a class="btn btn-light" href="{{ route('admin.users.index') }}">Batal</a></div>
    </form>
</div></div>
@endsection
