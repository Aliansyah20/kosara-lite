@extends('layouts.admin')
@section('title', 'Admin · Laporan')

@section('admin-content')
@php $rp = fn($n) => 'Rp ' . number_format((float)$n, 0, ',', '.'); $s = $summary; @endphp

<h1 class="section-title h4 mb-1">Laporan &amp; Rekapitulasi</h1>
<p class="text-muted small mb-4">Ringkasan performa kos, transaksi sewa, dan pendapatan.</p>

{{-- Ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-num">{{ $s['total_kos'] }}</div><div class="stat-label">Total Kos</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-num">{{ $s['total_rooms'] }}</div><div class="stat-label">Total Kamar</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-num">{{ $s['occupancy_rate'] }}%</div><div class="stat-label">Okupansi</div></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-num" style="font-size:1.3rem;">{{ $rp($s['revenue_verified']) }}</div><div class="stat-label">Pendapatan Verifikasi</div></div></div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card-kosara p-3 h-100">
            <h6 class="fw-bold mb-3" style="color:var(--emerald);">Status Kontrak</h6>
            <table class="table table-sm mb-0">
                <tr><td>Menunggu Persetujuan</td><td class="text-end"><span class="badge badge-pending">{{ $s['contracts_pending'] }}</span></td></tr>
                <tr><td>Disetujui</td><td class="text-end"><span class="badge badge-approved">{{ $s['contracts_approved'] }}</span></td></tr>
                <tr><td>Selesai</td><td class="text-end"><span class="badge badge-completed">{{ $s['contracts_completed'] }}</span></td></tr>
                <tr><td>Ditolak</td><td class="text-end"><span class="badge badge-rejected">{{ $s['contracts_rejected'] }}</span></td></tr>
                <tr class="fw-bold"><td>Total Kontrak</td><td class="text-end">{{ $s['contracts_total'] }}</td></tr>
                <tr><td>Nilai Sewa (disetujui+selesai)</td><td class="text-end money">{{ $rp($s['total_rental_value']) }}</td></tr>
                <tr><td>Bayar Menunggu Verifikasi</td><td class="text-end money">{{ $rp($s['revenue_pending']) }}</td></tr>
            </table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-kosara p-3 h-100">
            <h6 class="fw-bold mb-3" style="color:var(--emerald);">Pendapatan per Bulan (Terverifikasi)</h6>
            @if($revenueMonthly->isEmpty())<p class="text-muted small mb-0">Belum ada pendapatan.</p>
            @else
            <table class="table table-sm mb-0">
                <thead><tr><th>Bulan</th><th class="text-end">Total</th></tr></thead>
                <tbody>@foreach($revenueMonthly as $row)<tr><td>{{ $row->bulan }}</td><td class="text-end money">{{ $rp($row->total) }}</td></tr>@endforeach</tbody>
            </table>
            @endif
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card-kosara p-3 h-100">
            <h6 class="fw-bold mb-3" style="color:var(--emerald);">Kos dengan Kamar Terisi Terbanyak</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Kos</th><th class="text-end">Terisi / Total</th></tr></thead>
                <tbody>@foreach($topKos as $k)<tr><td>{{ $k->name }}</td><td class="text-end">{{ $k->occupied }} / {{ $k->rooms_count }}</td></tr>@endforeach</tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-kosara p-3 h-100">
            <h6 class="fw-bold mb-3" style="color:var(--emerald);">Kos per Kota</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Kota</th><th class="text-end">Jumlah Kos</th></tr></thead>
                <tbody>@foreach($byCity as $c)<tr><td>{{ $c->city }}</td><td class="text-end">{{ $c->total }}</td></tr>@endforeach</tbody>
            </table>
        </div>
    </div>
</div>

<div class="alert alert-secondary small">
    Kamar kosong: <strong>{{ $s['rooms_available'] }}</strong> · Kamar terisi: <strong>{{ $s['rooms_occupied'] }}</strong> ·
    Data ini dihitung otomatis dari tabel <code>kos</code>, <code>rooms</code>, <code>contracts</code>, <code>payments</code>.
</div>
@endsection
