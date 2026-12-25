@if ($paginator->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-3">
        <a class="btn btn-outline-success btn-sm @if($paginator->onFirstPage()) disabled @endif" href="{{ $paginator->previousPageUrl() }}">&laquo; Sebelumnya</a>
        <span class="small text-muted">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
        <a class="btn btn-outline-success btn-sm @if(! $paginator->hasMorePages()) disabled @endif" href="{{ $paginator->nextPageUrl() }}">Berikutnya &raquo;</a>
    </div>
@endif
