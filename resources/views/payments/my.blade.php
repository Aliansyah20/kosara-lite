@extends('layouts.app')
@section('title', 'Pembayaran Saya')

@section('content')
@php
    $statusLabels = config('kosara.payment_statuses');
    $methodLabels = config('kosara.payment_methods');
@endphp

<h1 class="section-title h3 mb-3">Pembayaran Saya</h1>

{{-- form catat pembayaran --}}
<div class="card-kosara p-4 mb-4" style="background:var(--ivory);">
    <h5 class="fw-bold mb-3" style="color:var(--emerald);">Catat Pembayaran</h5>
    <form method="POST" action="{{ route('my.payments.store') }}" novalidate>
        @csrf
        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label fw-semibold" for="contract_id">Kontrak <span class="required-mark">*</span></label>
                <select name="contract_id" id="contract_id" class="form-select @error('contract_id') is-invalid @enderror" required>
                    <option value="">— Pilih kontrak —</option>
                    @foreach($myContracts as $c)
                        <option value="{{ $c->id }}" @selected(old('contract_id') == $c->id)>#{{ $c->id }} {{ $c->room->kos->name }} Kamar {{ $c->room->room_number }}</option>
                    @endforeach
                </select>
                @error('contract_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold" for="amount">Jumlah (Rp) <span class="required-mark">*</span></label>
                <input type="number" name="amount" id="amount" value="{{ old('amount') }}" class="form-control @error('amount') is-invalid @enderror" required min="1" step="1000" placeholder="1000000">
                @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold" for="payment_method">Metode <span class="required-mark">*</span></label>
                <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                    @foreach($methodLabels as $val => $label)<option value="{{ $val }}" @selected(old('payment_method')==$val)>{{ $label }}</option>@endforeach
                </select>
                @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold" for="paid_at">Tgl Bayar</label>
                <input type="date" name="paid_at" id="paid_at" value="{{ old('paid_at', date('Y-m-d')) }}" class="form-control" max="{{ date('Y-m-d') }}">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold" for="proof_note">Catatan / Bukti</label>
                <input type="text" name="proof_note" id="proof_note" value="{{ old('proof_note') }}" class="form-control" maxlength="255" placeholder="mis. ref transfer 12345">
            </div>
            <div class="col-12"><button class="btn btn-emerald" type="submit" @disabled($myContracts->isEmpty())>Catat Pembayaran</button></div>
        </div>
    </form>
</div>

@if($payments->isEmpty())
    <div class="alert alert-info text-center py-4">Belum ada pembayaran.</div>
@else
<div class="table-responsive card-kosara">
    <table class="table table-kosara mb-0">
        <thead><tr><th>#</th><th>Kontrak</th><th class="text-end">Jumlah</th><th>Metode</th><th>Tgl Bayar</th><th class="text-center">Status</th></tr></thead>
        <tbody>
            @foreach($payments as $p)
                <tr>
                    <td>#{{ $p->id }}</td>
                    <td>Kontrak #{{ $p->contract_id }}<br><span class="small text-muted">{{ $p->contract->room->kos->name ?? '' }}</span></td>
                    <td class="text-end money">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                    <td>{{ $methodLabels[$p->payment_method] ?? $p->payment_method }}</td>
                    <td>{{ $p->paid_at?->format('d M Y') ?? '-' }}</td>
                    <td class="text-center"><span class="badge badge-{{ $p->status }}">{{ $statusLabels[$p->status] ?? $p->status }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $payments->links() }}</div>
@endif
@endsection
