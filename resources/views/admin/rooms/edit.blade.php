@extends('layouts.admin')
@section('title', 'Admin · Edit Kamar')

@section('admin-content')
<h1 class="section-title h4 mb-3">Edit Kamar {{ $room->room_number }} — {{ $kos->name }}</h1>
<div class="card-kosara p-4">
    <form method="POST" action="{{ route('admin.kos.rooms.update', [$kos, $room]) }}" novalidate>
        @csrf @method('PUT')
        @include('partials.room-form', ['room' => $room])
        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.kos.rooms.index', $kos) }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-emerald">Perbarui Kamar</button>
        </div>
    </form>
</div>
@endsection
