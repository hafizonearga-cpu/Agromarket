@extends('layouts.dashboard')
@section('title', 'Kategori Produk')
@section('content')
<a class="btn btn-agro mb-3" href="{{ route('admin.categories.create') }}"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Ikon</th><th>Nama</th><th>Deskripsi</th><th>Produk</th><th>Aksi</th></tr></thead>
        <tbody>
        @foreach ($categories as $category)
            <tr><td>@include('partials.category-icon', ['size' => 'icon-sm'])</td><td>{{ $category->name }}</td><td>{{ $category->description }}</td><td>{{ $category->products_count }}</td>
                <td class="text-nowrap">
                    <a class="btn btn-outline-success btn-sm" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline" data-confirm="Hapus kategori {{ $category->name }}?">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Hapus</button></form>
                </td></tr>
        @endforeach
        </tbody>
    </table>
</div></div>
@endsection
