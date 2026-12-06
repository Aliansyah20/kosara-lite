@extends('layouts.app')
@section('title', 'Ajukan Sewa')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('kos.show', $room->kos) }}">{{ $room->kos->name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Ajukan Sewa</li>
            </ol>
        </nav>

        <div class="card-kosara p-4 p-md-5">
            <h1 class="section-title h4 mb-1">Ajukan Sewa Kamar</h1>
            <p class="text-muted small mb-4">Lengkapi data. Kontrak akan diproses dengan status <strong>Menunggu Persetujuan</strong>.</p>

            <div class="room-chip mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <div class="fw-bold" style="color:var(--emerald);">{{ $room->kos->name }} · Kamar {{ $room->room_number }}</div>
                    <div class="small text-muted">{{ $room->kos->address }}, {{ $room->kos->city }} @if($room->size) · {{ $room->size }} @endif</div>
                </div>
                <div class="money fw-bold">Rp {{ number_format($room->price_monthly, 0, ',', '.') }}<span class="small text-muted fw-normal">/bln</span></div>
            </div>

            @if(!$room->is_available)
                <div class="alert alert-warning">Kamar ini saat ini sudah terisi. Silakan pilih kamar lain.</div>
            @endif

            <form method="POST" action="{{ route('contracts.store') }}" novalidate>
                @csrf
                <input type="hidden" name="room_id" value="{{ $room->id }}">

                <h6 class="fw-bold mt-2 mb-3" style="color:var(--forest);">Data Penyewa</h6>
                <div class="mb-3">
                    <label for="renter_name" class="form-label fw-semibold">Nama Penyewa <span class="required-mark">*</span></label>
                    <input type="text" id="renter_name" name="renter_name" value="{{ old('renter_name', auth()->user()->name) }}"
                           class="form-control @error('renter_name') is-invalid @enderror" required minlength="3" maxlength="100" placeholder="Nama lengkap">
                    @error('renter_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="renter_phone" class="form-label fw-semibold">No. Telepon <span class="required-mark">*</span></label>
                        <input type="tel" id="renter_phone" name="renter_phone" value="{{ old('renter_phone', auth()->user()->phone) }}"
                               class="form-control @error('renter_phone') is-invalid @enderror" required maxlength="30" pattern="[0-9+\-\s]{6,30}" placeholder="0812xxxxxxx">
                        @error('renter_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="renter_email" class="form-label fw-semibold">Email <span class="text-muted small">(opsional)</span></label>
                        <input type="email" id="renter_email" name="renter_email" value="{{ old('renter_email', auth()->user()->email) }}"
                               class="form-control @error('renter_email') is-invalid @enderror" maxlength="150" placeholder="nama@email.com">
                        @error('renter_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <h6 class="fw-bold mt-4 mb-3" style="color:var(--forest);">Durasi Sewa</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="start_date" class="form-label fw-semibold">Tanggal Mulai <span class="required-mark">*</span></label>
                        <input type="date" id="start_date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}"
                               class="form-control @error('start_date') is-invalid @enderror" required min="{{ date('Y-m-d') }}">
                        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="duration_months" class="form-label fw-semibold">Durasi (bulan) <span class="required-mark">*</span></label>
                        <input type="number" id="duration_months" name="duration_months" value="{{ old('duration_months', 1) }}"
                               class="form-control @error('duration_months') is-invalid @enderror" required min="1" max="36" step="1">
                        @error('duration_months')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-4 mt-3">
                    <label for="notes" class="form-label fw-semibold">Catatan <span class="text-muted small">(opsional)</span></label>
                    <textarea id="notes" name="notes" class="form-control @error('notes') is-invalid @enderror" rows="2" maxlength="1000" placeholder="Permintaan khusus...">{{ old('notes') }}</textarea>
                    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('kos.show', $room->kos) }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-gold" @disabled(!$room->is_available)>Kirim Permintaan Sewa</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
