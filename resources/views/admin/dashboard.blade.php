@extends('layouts.admin')
@section('title', 'Admin · Dashboard')

@section('admin-content')
@php $rp = fn($n) => 'Rp ' . number_format((float)$n, 0, ',', '.'); @endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="section-title h3 mb-0">Dashboard Admin</h1>
    <span class="text-muted small">KOSARA</span>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-num">{{ $stats['kos'] }}</div><div class="stat-label">Total Kos</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-num">{{ $stats['rooms'] }}</div><div class="stat-label">Total Kamar</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-num">{{ $stats['available'] }}</div><div class="stat-label">Kamar Kosong</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-num">{{ $stats['contracts_pending'] }}</div><div class="stat-label">Kontrak Pending</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-num">{{ $stats['contracts_approved'] }}</div><div class="stat-label">Kontrak Aktif</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-num">{{ $stats['payments_pending'] }}</div><div class="stat-label">Bayar Pending</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-num" style="font-size:1.3rem;">{{ $rp($stats['revenue']) }}</div><div class="stat-label">Pendapatan</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-num">{{ $stats['users'] }}</div><div class="stat-label">Pengguna</div></div></div>
</div>

<div class="d-flex gap-2 mb-4 flex-wrap">
    <a href="{{ route('admin.kos.create') }}" class="btn btn-emerald btn-sm">+ Kos</a>
    <a href="{{ route('admin.contracts.create') }}" class="btn btn-emerald btn-sm">+ Kontrak</a>
    <a href="{{ route('admin.payments.create') }}" class="btn btn-emerald btn-sm">+ Pembayaran</a>
    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-emerald btn-sm">Lihat Laporan</a>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-kosara p-3 h-100">
            <h6 class="fw-bold mb-3" style="color:var(--emerald);">Kontrak Terbaru</h6>
            @if($recentContracts->isEmpty())<p class="text-muted small mb-0">Belum ada kontrak.</p>
            @else
                <ul class="list-unstyled mb-0 small">
                    @foreach($recentContracts as $c)
                        <li class="d-flex justify-content-between border-bottom py-2">
                            <a href="{{ route('admin.contracts.show', $c) }}">#{{ $c->id }} {{ $c->renter_name }}</a>
                            <span><span class="badge badge-{{ $c->status }}">{{ config('kosara.contract_statuses')[$c->status] ?? $c->status }}</span> {{ $rp($c->total_price) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-kosara p-3 h-100">
            <h6 class="fw-bold mb-3" style="color:var(--emerald);">Pembayaran Terbaru</h6>
            @if($recentPayments->isEmpty())<p class="text-muted small mb-0">Belum ada pembayaran.</p>
            @else
                <ul class="list-unstyled mb-0 small">
                    @foreach($recentPayments as $p)
                        <li class="d-flex justify-content-between border-bottom py-2">
                            <span>Kontrak #{{ $p->contract_id }}</span>
                            <span><span class="badge badge-{{ $p->status }}">{{ config('kosara.payment_statuses')[$p->status] ?? $p->status }}</span> {{ $rp($p->amount) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection
