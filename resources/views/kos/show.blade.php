@extends('layouts.app')
@section('title', $kos->name)

@section('content')
@php $typeLabels = config('kosara.kos_types'); @endphp

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('kos.index') }}">Katalog Kos</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $kos->name }}</li>
    </ol>
</nav>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        @if($kos->thumbnail)
            <img src="{{ $kos->thumbnail }}" alt="{{ $kos->name }}" class="img-fluid rounded-4 shadow-sm w-100" style="max-height:320px;object-fit:cover;">
        @else
            <div class="placeholder-thumb rounded-4" style="height:320px;font-size:4rem;">{{ strtoupper(substr($kos->name,0,1)) }}</div>
        @endif
    </div>
    <div class="col-lg-7">
        <div class="d-flex align-items-center gap-2 mb-2">
            <h1 class="section-title h3 mb-0">{{ $kos->name }}</h1>
            <span class="badge badge-{{ $kos->type }}">{{ $typeLabels[$kos->type] ?? $kos->type }}</span>
        </div>
        <p class="text-muted mb-2"><span aria-hidden="true">📍</span> {{ $kos->address }}, {{ $kos->city }}</p>
        @if($kos->phone)<p class="text-muted mb-2"><span aria-hidden="true">📞</span> {{ $kos->phone }}</p>@endif
        <p class="mb-3">{{ $kos->description }}</p>
        @php $facs = $kos->facilityList(); @endphp
        @if(!empty($facs))
            <div class="mb-3">
                <div class="small fw-semibold text-muted text-uppercase mb-1" style="letter-spacing:.5px;">Fasilitas kos</div>
                <div class="d-flex flex-wrap gap-1">
                    @foreach($facs as $f)<span class="badge rounded-pill" style="background:var(--ivory);color:var(--forest);">{{ $f }}</span>@endforeach
                </div>
            </div>
        @endif
    </div>
</div>

<h2 class="section-title h5 mb-3">Daftar Kamar</h2>
@if($kos->rooms->isEmpty())
    <div class="alert alert-info">Belum ada kamar terdaftar di kos ini.</div>
@else
    <div class="table-responsive card-kosara">
        <table class="table table-kosara mb-0">
            <thead>
                <tr>
                    <th>No. Kamar</th>
                    <th>Ukuran</th>
                    <th class="text-end">Harga / bulan</th>
                    <th>Fasilitas</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kos->rooms as $room)
                    <tr>
                        <td class="fw-semibold">{{ $room->room_number }}</td>
                        <td>{{ $room->size ?? '-' }}</td>
                        <td class="text-end money">Rp {{ number_format($room->price_monthly, 0, ',', '.') }}</td>
                        <td class="small">{{ implode(', ', $room->facilityList()) ?: '-' }}</td>
                        <td class="text-center">
                            @if($room->is_available)<span class="badge badge-avail">Tersedia</span>@else<span class="badge badge-full">Terisi</span>@endif
                        </td>
                        <td class="text-end">
                            @if($room->is_available)
                                @auth
                                    <a href="{{ route('contracts.create', $room) }}" class="btn btn-emerald btn-sm">Sewa</a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-outline-emerald btn-sm">Masuk untuk Sewa</a>
                                @endauth
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
