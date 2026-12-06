@extends('layouts.admin')
@section('title', 'Admin · Kontrak')

@section('admin-content')
@php $statusLabels = config('kosara.contract_statuses'); @endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="section-title h4 mb-0">Kontrak Sewa</h1>
    <a href="{{ route('admin.contracts.create') }}" class="btn btn-emerald btn-sm">+ Kontrak Baru</a>
</div>

<form method="GET" class="card-kosara p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm" aria-label="Status">
                <option value="">Semua status</option>
                @foreach($statusLabels as $val => $label)<option value="{{ $val }}" @selected(request('status')==$val)>{{ $label }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-5"><input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari penyewa..."></div>
        <div class="col-md-3"><button class="btn btn-emerald btn-sm w-100">Filter</button></div>
    </div>
</form>

@if($contracts->isEmpty())
    <div class="alert alert-info">Belum ada kontrak.</div>
@else
<div class="table-responsive card-kosara">
    <table class="table table-kosara mb-0">
        <thead><tr><th>#</th><th>Penyewa</th><th>Kos · Kamar</th><th>Periode</th><th class="text-end">Total</th><th class="text-center">Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
            @foreach($contracts as $c)
                <tr>
                    <td>#{{ $c->id }}</td>
                    <td><strong>{{ $c->renter_name }}</strong><br><span class="small text-muted">{{ $c->renter_phone }}</span></td>
                    <td>{{ $c->room->kos->name ?? '-' }}<br><span class="small text-muted">Kamar {{ $c->room->room_number ?? '-' }}</span></td>
                    <td class="small">{{ $c->start_date->format('d M Y') }}<br>→ {{ $c->end_date->format('d M Y') }}</td>
                    <td class="text-end money">Rp {{ number_format($c->total_price, 0, ',', '.') }}</td>
                    <td class="text-center"><span class="badge badge-{{ $c->status }}">{{ $statusLabels[$c->status] ?? $c->status }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.contracts.show', $c) }}" class="btn btn-outline-emerald btn-sm">Detail</a>
                        <a href="{{ route('admin.contracts.edit', $c) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.contracts.destroy', $c) }}" class="d-inline" onsubmit="return confirm('Hapus kontrak ini?');">
                            @csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $contracts->links() }}</div>
@endif
@endsection
