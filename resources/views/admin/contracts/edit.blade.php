@extends('layouts.admin')
@section('title', 'Admin · Edit Kontrak')

@section('admin-content')
<h1 class="section-title h4 mb-3">Edit Kontrak #{{ $contract->id }}</h1>
<div class="card-kosara p-4">
    <form method="POST" action="{{ route('admin.contracts.update', $contract) }}" novalidate>
        @csrf @method('PUT')
        @include('partials.contract-form', ['contract' => $contract, 'rooms' => $rooms, 'users' => collect()])
        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.contracts.show', $contract) }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-emerald">Perbarui Kontrak</button>
        </div>
    </form>
</div>
@endsection
