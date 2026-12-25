@extends('layouts.dashboard')
@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('content')
<div class="card" style="max-width: 600px"><div class="card-body">
    <form method="POST" enctype="multipart/form-data" class="row g-3" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($category->exists) @method('PUT') @endif
        <div class="col-12"><label class="form-label">Nama kategori</label><input class="form-control" name="name" value="{{ old('name', $category->name) }}" required></div>
        <div class="col-12">
            <label class="form-label" for="icon_image">Gambar ikon (JPG/PNG/WEBP, maks. 1 MB)</label>
            <input class="form-control" type="file" id="icon_image" name="icon_image" accept=".jpg,.jpeg,.png,.webp" @required(! $category->exists)>
            @if ($category->exists)
                <div class="d-flex align-items-center gap-2 mt-2">
                    <span class="small text-muted">Ikon saat ini:</span>
                    @include('partials.category-icon', ['size' => 'icon-lg'])
                </div>
                <div class="form-text">Kosongkan jika ikon tidak diganti.</div>
            @endif
        </div>
        <div class="col-12"><label class="form-label">Deskripsi</label><input class="form-control" name="description" value="{{ old('description', $category->description) }}"></div>
        <div class="col-12"><button class="btn btn-agro">Simpan</button> <a class="btn btn-light" href="{{ route('admin.categories.index') }}">Batal</a></div>
    </form>
</div></div>
@endsection
