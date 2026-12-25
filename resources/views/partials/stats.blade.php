<div class="row g-3 mb-4">
    @foreach ($stats as $label => [$value, $icon])
        <div class="col-6 col-xl-{{ count($stats) === 6 ? 4 : 3 }}">
            <div class="card stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
                <span class="stat-icon d-none d-sm-flex"><i class="bi {{ $icon }}"></i></span>
                <div class="min-w-0"><div class="small text-muted">{{ $label }}</div><div class="fs-5 fw-bold text-break">{{ $value }}</div></div>
            </div></div>
        </div>
    @endforeach
</div>
