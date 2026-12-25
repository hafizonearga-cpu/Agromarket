@extends('layouts.dashboard')
@section('title', 'Informasi Website')
@section('content')
<div class="card" style="max-width: 720px"><div class="card-body">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="row g-3">
        @csrf @method('PUT')
        @foreach (['site_name' => 'Nama website', 'tagline' => 'Slogan', 'email' => 'Email', 'phone' => 'Telepon', 'address' => 'Alamat', 'bank_account' => 'Rekening tujuan transfer'] as $key => $label)
            <div class="col-md-6"><label class="form-label">{{ $label }}</label><input class="form-control" name="{{ $key }}" value="{{ old($key, $settings[$key]) }}" required></div>
        @endforeach
        <div class="col-12"><label class="form-label">Tentang website</label><textarea class="form-control" name="about" rows="4" required>{{ old('about', $settings['about']) }}</textarea></div>
        <div class="col-12"><button class="btn btn-agro">Simpan</button></div>
    </form>
</div></div>
@endsection
