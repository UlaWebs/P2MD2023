{{-- Kop laporan. Parameter: $reportTitle, $periode (string, opsional). --}}
<div class="text-center mb-4">
    <h4 class="mb-1 text-uppercase">{{ $reportTitle }}</h4>
    <p class="mb-0 fw-semibold text-muted">{{ config('app.name', 'Wonderful Rotan') }}</p>
    @if (!empty($periode))
        <p class="mb-0 text-muted">{{ $periode }}</p>
    @endif
</div>
