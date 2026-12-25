@extends('layouts.dashboard')
@section('title', 'Data Pengguna')
@section('content')
<div class="d-flex flex-wrap gap-2 mb-3">
    <a class="btn btn-agro btn-sm me-auto" href="{{ route('admin.users.create') }}"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
    @foreach (['' => 'Semua', 'petani' => 'Akun Petani', 'pembeli' => 'Akun Pembeli', 'admin' => 'Admin'] as $key => $label)
        <a class="btn btn-sm {{ (string) $role === $key ? 'btn-agro' : 'btn-outline-success' }}" href="{{ route('admin.users.index', $key ? ['role' => $key] : []) }}">{{ $label }}</a>
    @endforeach
</div>
<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Telepon</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @foreach ($users as $user)
            <tr>
                <td>{{ $user->name }}@if($user->farm_name)<div class="small text-muted">{{ $user->farm_name }}</div>@endif</td>
                <td>{{ $user->email }}</td><td>{{ ucfirst($user->role) }}</td><td>{{ $user->phone }}</td>
                <td><span class="badge text-bg-{{ $user->is_active ? 'success' : 'secondary' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td class="text-nowrap">
                    <a class="btn btn-outline-success btn-sm" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline" data-confirm="Hapus {{ $user->name }}?">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Hapus</button></form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div></div>
{{ $users->links('partials.pagination') }}
@endsection
