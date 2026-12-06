@extends('layouts.admin')
@section('title', 'Admin · Pembayaran')

@section('admin-content')
@php $payStatus = config('kosara.payment_statuses'); $methodLabels = config('kosara.payment_methods'); @endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="section-title h4 mb-0">Pembayaran</h1>
    <a href="{{ route('admin.payments.create') }}" class="btn btn-emerald btn-sm">+ Catat Pembayaran</a>
</div>

<form method="GET" class="card-kosara p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm" aria-label="Status">
                <option value="">Semua status</option>
                @foreach($payStatus as $val => $label)<option value="{{ $val }}" @selected(request('status')==$val)>{{ $label }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-emerald btn-sm w-100">Filter</button></div>
    </div>
</form>

@if($payments->isEmpty())
    <div class="alert alert-info">Belum ada pembayaran.</div>
@else
<div class="table-responsive card-kosara">
    <table class="table table-kosara mb-0">
        <thead><tr><th>#</th><th>Kontrak · Penyewa</th><th class="text-end">Jumlah</th><th>Metode</th><th>Tgl Bayar</th><th class="text-center">Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
            @foreach($payments as $p)
                <tr>
                    <td>#{{ $p->id }}</td>
                    <td><a href="{{ route('admin.contracts.show', $p->contract_id) }}">Kontrak #{{ $p->contract_id }}</a><br><span class="small text-muted">{{ $p->contract->renter_name ?? '' }}</span></td>
                    <td class="text-end money">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                    <td>{{ $methodLabels[$p->payment_method] ?? $p->payment_method }}</td>
                    <td>{{ $p->paid_at?->format('d M Y') ?? '-' }}</td>
                    <td class="text-center"><span class="badge badge-{{ $p->status }}">{{ $payStatus[$p->status] ?? $p->status }}</span></td>
                    <td class="text-end text-nowrap">
                        @if($p->status === 'pending')
                            <form method="POST" action="{{ route('admin.payments.verify', $p) }}" class="d-inline">@csrf<button class="btn btn-success btn-sm">Verifikasi</button></form>
                            <form method="POST" action="{{ route('admin.payments.reject', $p) }}" class="d-inline" onsubmit="return confirm('Tolak pembayaran ini?');">@csrf<button class="btn btn-outline-danger btn-sm">Tolak</button></form>
                        @endif
                        <a href="{{ route('admin.payments.edit', $p) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.payments.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus pembayaran ini?');">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $payments->links() }}</div>
@endif
@endsection
