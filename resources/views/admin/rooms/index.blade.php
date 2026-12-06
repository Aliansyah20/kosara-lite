@extends('layouts.admin')
@section('title', 'Admin · Kamar ' . $kos->name)

@section('admin-content')
<nav aria-label="breadcrumb" class="mb-3"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('admin.kos.index') }}">Data Kos</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $kos->name }}</li>
</ol></nav>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h1 class="section-title h4 mb-0">Kamar — {{ $kos->name }}</h1><div class="small text-muted">{{ $kos->city }}</div></div>
    <a href="{{ route('admin.kos.rooms.create', $kos) }}" class="btn btn-emerald btn-sm">+ Tambah Kamar</a>
</div>

@if($rooms->isEmpty())
    <div class="alert alert-info">Belum ada kamar. <a href="{{ route('admin.kos.rooms.create', $kos) }}">Tambahkan kamar</a>.</div>
@else
<div class="table-responsive card-kosara">
    <table class="table table-kosara mb-0">
        <thead><tr><th>No. Kamar</th><th>Ukuran</th><th class="text-end">Harga/bln</th><th>Fasilitas</th><th class="text-center">Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
            @foreach($rooms as $room)
                <tr>
                    <td class="fw-semibold">{{ $room->room_number }}</td>
                    <td>{{ $room->size ?? '-' }}</td>
                    <td class="text-end money">Rp {{ number_format($room->price_monthly, 0, ',', '.') }}</td>
                    <td class="small">{{ implode(', ', $room->facilityList()) ?: '-' }}</td>
                    <td class="text-center">@if($room->is_available)<span class="badge badge-avail">Tersedia</span>@else<span class="badge badge-full">Terisi</span>@endif</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.kos.rooms.edit', [$kos, $room]) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.kos.rooms.destroy', [$kos, $room]) }}" class="d-inline" onsubmit="return confirm('Hapus kamar ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $rooms->links() }}</div>
@endif
@endsection
