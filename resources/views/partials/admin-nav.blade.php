@php
    $route = request()->route()?->getName() ?? '';
    $items = [
        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'D', 'match' => 'admin.dashboard'],
        ['route' => 'admin.kos.index', 'label' => 'Data Kos', 'icon' => 'K', 'match' => 'admin.kos'],
        ['route' => 'admin.contracts.index', 'label' => 'Kontrak Sewa', 'icon' => 'C', 'match' => 'admin.contracts'],
        ['route' => 'admin.payments.index', 'label' => 'Pembayaran', 'icon' => 'P', 'match' => 'admin.payments'],
        ['route' => 'admin.reports.index', 'label' => 'Laporan', 'icon' => 'R', 'match' => 'admin.reports'],
        ['route' => 'admin.users.index', 'label' => 'Pengguna', 'icon' => 'U', 'match' => 'admin.users'],
    ];
@endphp
<div class="card-kosara p-3">
    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
        <span class="brand-mark" style="width:36px;height:36px;background:var(--gold);color:var(--emerald);">A</span>
        <div><div class="fw-bold" style="color:var(--emerald);">Admin Panel</div><div class="small text-muted">{{ auth()->user()->name }}</div></div>
    </div>
    <nav class="nav flex-column gap-1">
        @foreach($items as $item)
            @php $active = str_starts_with($route, $item['match']); @endphp
            <a href="{{ route($item['route']) }}"
               class="nav-link rounded-3 px-3 py-2 d-flex align-items-center gap-2 {{ $active ? 'active fw-semibold' : '' }}"
               style="{{ $active ? 'background:var(--emerald);color:#fff;' : 'color:var(--forest);' }}">
                <span class="badge {{ $active ? 'bg-warning text-dark' : 'bg-secondary' }}" style="width:24px;">{{ $item['icon'] }}</span>
                {{ $item['label'] }}
            </a>
        @endforeach
        <hr class="my-2">
        <a href="{{ route('home') }}" class="nav-link rounded-3 px-3 py-2" style="color:var(--forest);">← Kembali ke Situs</a>
    </nav>
</div>
