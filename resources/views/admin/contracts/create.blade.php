@extends('layouts.admin')
@section('title', 'Admin · Kontrak Baru')

@section('admin-content')
<h1 class="section-title h4 mb-3">Kontrak Baru</h1>
<div class="card-kosara p-4">
    <form method="POST" action="{{ route('admin.contracts.store') }}" novalidate>
        @csrf
        @include('partials.contract-form', ['contract' => null, 'rooms' => $rooms, 'users' => $users, 'selectedRoom' => $selectedRoom ?? null])
        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.contracts.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-emerald">Buat Kontrak</button>
        </div>
    </form>
</div>
@endsection
