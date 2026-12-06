@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h1 class="section-title h3 mb-1">Halo, {{ auth()->user()->name }}!</h1>
    <p class="text-muted mb-0">
        Akun <strong>{{ auth()->user()->role }}</strong>
        @if(auth()->user()->isAdmin()) · <a href="{{ route('admin.dashboard') }}">Buka Admin Panel</a> @endif
    </p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card-kosara p-4 h-100">
            <h5 class="fw-bold" style="color:var(--emerald);">Cari &amp; Sewa Kos</h5>
            <p class="text-muted small">Telusuri katalog kos, pilih kamar kosong, dan ajukan kontrak sewa.</p>
            <a href="{{ route('kos.index') }}" class="btn btn-emerald btn-sm">Cari Kos</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-kosara p-4 h-100">
            <h5 class="fw-bold" style="color:var(--emerald);">Kontrak Saya</h5>
            <p class="text-muted small">Pantau status kontrak sewa kamu: menunggu, disetujui, ditolak, atau selesai.</p>
            <a href="{{ route('my.contracts') }}" class="btn btn-emerald btn-sm">Lihat Kontrak</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-kosara p-4 h-100">
            <h5 class="fw-bold" style="color:var(--emerald);">Pembayaran Saya</h5>
            <p class="text-muted small">Catat pembayaran &amp; lihat status verifikasi untuk kontrak kamu.</p>
            <a href="{{ route('my.payments') }}" class="btn btn-emerald btn-sm">Lihat Pembayaran</a>
        </div>
    </div>
</div>
@endsection
