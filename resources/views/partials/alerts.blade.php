@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3">
        <i class="bi bi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-danger mt-3">
        @foreach ($errors->all() as $error)
            <div><i class="bi bi-exclamation-circle"></i> {{ $error }}</div>
        @endforeach
    </div>
@endif
