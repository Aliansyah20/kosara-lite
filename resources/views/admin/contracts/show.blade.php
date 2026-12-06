@extends('layouts.admin')
@section('title', 'Admin · Kontrak #' . $contract->id)

@section('admin-content')
@php
    $statusLabels = config('kosara.contract_statuses');
    $payStatus = config('kosara.payment_statuses');
    $methodLabels = config('kosara.payment_methods');
    $rp = fn($n) => 'Rp ' . number_format((float)$n, 0, ',', '.');
@endphp

<div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1"><li class="breadcrumb-item"><a href="{{ route('admin.contracts.index') }}">Kontrak</a></li><li class="breadcrumb-item active">#{{ $contract->id }}</li></ol></nav>
        <h1 class="section-title h4 mb-0">Kontrak #{{ $contract->id }}</h1>
    </div>
    <span class="badge badge-{{ $contract->status }} fs-6">{{ $statusLabels[$contract->status] ?? $contract->status }}</span>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-kosara p-4 mb-4">
            <h6 class="fw-bold mb-3" style="color:var(--emerald);">Detail Kontrak</h6>
            <table class="table table-sm mb-0">
                <tr><td class="text-muted">Penyewa</td><td><strong>{{ $contract->renter_name }}</strong></td></tr>
                <tr><td class="text-muted">Telepon</td><td>{{ $contract->renter_phone }}</td></tr>
                <tr><td class="text-muted">Email</td><td>{{ $contract->renter_email ?? '-' }}</td></tr>
                <tr><td class="text-muted">Kos · Kamar</td><td>{{ $contract->room->kos->name ?? '-' }} · Kamar {{ $contract->room->room_number ?? '-' }}</td></tr>
                <tr><td class="text-muted">Akun penghuni</td><td>{{ $contract->user->name ?? '—' }}</td></tr>
                <tr><td class="text-muted">Mulai</td><td>{{ $contract->start_date->format('d M Y') }}</td></tr>
                <tr><td class="text-muted">Selesai</td><td>{{ $contract->end_date->format('d M Y') }}</td></tr>
                <tr><td class="text-muted">Durasi</td><td>{{ $contract->duration_months }} bulan</td></tr>
                <tr><td class="text-muted">Total sewa</td><td class="money fw-bold">{{ $rp($contract->total_price) }}</td></tr>
                <tr><td class="text-muted">Catatan</td><td>{{ $contract->notes ?? '-' }}</td></tr>
            </table>
        </div>

        {{-- aksi status --}}
        <div class="card-kosara p-4 mb-4" style="background:var(--ivory);">
            <h6 class="fw-bold mb-3" style="color:var(--emerald);">Aksi Kontrak</h6>
            <div class="d-flex gap-2 flex-wrap">
                @if($contract->status === 'pending')
                    <form method="POST" action="{{ route('admin.contracts.approve', $contract) }}">@csrf<button class="btn btn-success btn-sm">Setujui Kontrak</button></form>
                    <form method="POST" action="{{ route('admin.contracts.reject', $contract) }}" onsubmit="return confirm('Tolak kontrak ini?');">@csrf<button class="btn btn-danger btn-sm">Tolak</button></form>
                @endif
                @if($contract->status === 'approved')
                    <form method="POST" action="{{ route('admin.contracts.complete', $contract) }}" onsubmit="return confirm('Tandai selesai? Kamar akan dikosongkan.');">@csrf<button class="btn btn-secondary btn-sm">Tandai Selesai</button></form>
                @endif
                <a href="{{ route('admin.contracts.edit', $contract) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                <a href="{{ route('admin.payments.create', ['contract_id' => $contract->id]) }}" class="btn btn-emerald btn-sm">+ Catat Pembayaran</a>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-kosara p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0" style="color:var(--emerald);">Pembayaran</h6>
                <span class="small text-muted">Terbayar {{ $rp($contract->verifiedPaid()) }} / {{ $rp($contract->total_price) }}</span>
            </div>
            @if($contract->payments->isEmpty())
                <p class="text-muted small mb-0">Belum ada pembayaran.</p>
            @else
                <ul class="list-unstyled mb-0 small">
                    @foreach($contract->payments as $p)
                        <li class="border-bottom py-2">
                            <div class="d-flex justify-content-between"><span class="money">{{ $rp($p->amount) }}</span><span class="badge badge-{{ $p->status }}">{{ $payStatus[$p->status] ?? $p->status }}</span></div>
                            <div class="text-muted">{{ $methodLabels[$p->payment_method] ?? $p->payment_method }} @if($p->paid_at) · {{ $p->paid_at->format('d M Y') }} @endif</div>
                        </li>
                    @endforeach
                </ul>
            @endif
            @php $remaining = $contract->remaining(); @endphp
            <div class="mt-3 pt-2 border-top d-flex justify-content-between"><span>Sisa tagihan</span><span class="money fw-bold">{{ $rp($remaining) }}</span></div>
        </div>
    </div>
</div>
@endsection
