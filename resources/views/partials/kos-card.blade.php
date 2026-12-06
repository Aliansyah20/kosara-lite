@php
    $typeLabels = config('kosara.kos_types');
    $available = $kos->available_rooms_count ?? $kos->availableRoomsCount();
    $total = $kos->rooms_count ?? $kos->rooms()->count();
    $min = $kos->minPrice();
@endphp
<div class="col-sm-6 col-lg-4">
    <div class="card-kosara h-100">
        @if($kos->thumbnail)
            <img src="{{ $kos->thumbnail }}" alt="{{ $kos->name }}" class="card-img-top" loading="lazy">
        @else
            <div class="placeholder-thumb">{{ strtoupper(substr($kos->name, 0, 1)) }}</div>
        @endif
        <div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                <h5 class="card-title fw-bold mb-0" style="color:var(--emerald);">{{ $kos->name }}</h5>
                <span class="badge badge-{{ $kos->type }}">{{ $typeLabels[$kos->type] ?? $kos->type }}</span>
            </div>
            <p class="text-muted small mb-2"><span aria-hidden="true">📍</span> {{ $kos->city }}</p>
            <p class="text-muted small mb-3 flex-grow-1">{{ \Illuminate\Support\Str::limit($kos->description ?? '', 90) }}</p>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="money fw-bold" style="color:var(--emerald);">
                    @if($min !== null) Rp {{ number_format($min, 0, ',', '.') }}<span class="text-muted small fw-normal">/bln</span> @else - @endif
                </span>
                <span class="badge {{ $available > 0 ? 'badge-avail' : 'badge-full' }}">
                    {{ $available }}/{{ $total }} kamar
                </span>
            </div>
            <a href="{{ route('kos.show', $kos) }}" class="btn btn-emerald w-100">Lihat Detail</a>
        </div>
    </div>
</div>
