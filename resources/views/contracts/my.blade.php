@extends('layouts.app')
@section('title', 'Kontrak Saya')

@section('content')
@php $statusLabels = config('kosara.contract_statuses'); @endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="section-title h3 mb-0">Kontrak Saya</h1>
    <a href="{{ route('kos.index') }}" class="btn btn-emerald btn-sm">+ Sewa Baru</a>
</div>

@if($contracts->isEmpty())
    <div class="alert alert-info text-center py-4">Anda belum memiliki kontrak. <a href="{{ route('kos.index') }}">Cari kos sekarang</a>.</div>
@else
<div class="table-responsive card-kosara">
    <table class="table table-kosara mb-0">
        <thead>
            <tr><th>#</th><th>Kos &amp; Kamar</th><th>Mulai</th><th>Selesai</th><th class="text-end">Total</th><th class="text-center">Status</th><th class="text-end">Sisa Bayar</th></tr>
        </thead>
        <tbody>
            @foreach($contracts as $c)
                <tr>
                    <td>#{{ $c->id }}</td>
                    <td><strong>{{ $c->room->kos->name }}</strong><br><span class="small text-muted">Kamar {{ $c->room->room_number }}</span></td>
                    <td>{{ $c->start_date->format('d M Y') }}</td>
                    <td>{{ $c->end_date->format('d M Y') }}</td>
                    <td class="text-end money">Rp {{ number_format($c->total_price, 0, ',', '.') }}</td>
                    <td class="text-center"><span class="badge badge-{{ $c->status }}">{{ $statusLabels[$c->status] ?? $c->status }}</span></td>
                    <td class="text-end money">Rp {{ number_format($c->remaining(), 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $contracts->links() }}</div>
@endif
@endsection
