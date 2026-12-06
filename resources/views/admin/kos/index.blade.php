@extends('layouts.admin')
@section('title', 'Admin · Data Kos')

@section('admin-content')
@php $typeLabels = config('kosara.kos_types'); @endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="section-title h4 mb-0">Data Kos</h1>
    <a href="{{ route('admin.kos.create') }}" class="btn btn-emerald btn-sm">+ Tambah Kos</a>
</div>

@if($kos->isEmpty())
    <div class="alert alert-info">Belum ada kos. <a href="{{ route('admin.kos.create') }}">Tambahkan sekarang</a>.</div>
@else
<div class="table-responsive card-kosara">
    <table class="table table-kosara mb-0">
        <thead><tr><th>Nama</th><th>Kota</th><th>Tipe</th><th class="text-center">Kamar</th><th class="text-center">Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
            @foreach($kos as $k)
                <tr>
                    <td><strong>{{ $k->name }}</strong><br><span class="small text-muted">{{ \Illuminate\Support\Str::limit($k->address, 40) }}</span></td>
                    <td>{{ $k->city }}</td>
                    <td><span class="badge badge-{{ $k->type }}">{{ $typeLabels[$k->type] ?? $k->type }}</span></td>
                    <td class="text-center">{{ $k->available_rooms_count ?? 0 }}/{{ $k->rooms_count ?? 0 }}</td>
                    <td class="text-center">@if($k->is_active)<span class="badge badge-avail">Aktif</span>@else<span class="badge bg-secondary">Nonaktif</span>@endif</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.kos.rooms.index', $k) }}" class="btn btn-outline-emerald btn-sm">Kamar</a>
                        <a href="{{ route('admin.kos.edit', $k) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.kos.destroy', $k) }}" class="d-inline" onsubmit="return confirm('Hapus kos ini beserta kamar & kontraknya?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $kos->links() }}</div>
@endif
@endsection
