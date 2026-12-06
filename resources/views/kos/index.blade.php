@extends('layouts.app')
@section('title', 'Cari Kos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="section-title h3 mb-0">Katalog Kos</h1>
    <span class="text-muted small">{{ $kos->total() }} kos ditemukan</span>
</div>

<form method="GET" action="{{ route('kos.index') }}" class="card-kosara p-3 mb-4">
    <div class="row g-2">
        <div class="col-md-5">
            <label class="form-label small fw-semibold" for="q">Kata kunci</label>
            <input type="text" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama kos, kota, atau alamat" maxlength="100">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold" for="type">Tipe kos</label>
            <select id="type" name="type" class="form-select">
                <option value="">Semua tipe</option>
                @foreach(config('kosara.kos_types') as $val => $label)
                    <option value="{{ $val }}" @selected(request('type') === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold" for="city">Kota</label>
            <select id="city" name="city" class="form-select">
                <option value="">Semua kota</option>
                @foreach($cities as $city)
                    <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <button class="btn btn-emerald w-100" type="submit">Cari</button>
        </div>
    </div>
    @if(request('q') || request('type') || request('city'))
        <div class="mt-2"><a href="{{ route('kos.index') }}" class="small">Reset filter</a></div>
    @endif
</form>

@if($kos->isEmpty())
    <div class="alert alert-info text-center py-4">Tidak ada kos yang cocok. Coba ubah kata kunci atau filter.</div>
@else
    <div class="row g-4">
        @foreach($kos as $item)
            @include('partials.kos-card', ['kos' => $item])
        @endforeach
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $kos->links() }}</div>
@endif
@endsection
