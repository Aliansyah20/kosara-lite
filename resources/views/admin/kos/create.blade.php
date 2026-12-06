@extends('layouts.admin')
@section('title', 'Admin · Tambah Kos')

@section('admin-content')
<h1 class="section-title h4 mb-3">Tambah Kos</h1>
<div class="card-kosara p-4">
    <form method="POST" action="{{ route('admin.kos.store') }}" novalidate>
        @csrf
        @include('partials.kos-form', ['kos' => null])
        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.kos.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-emerald">Simpan Kos</button>
        </div>
    </form>
</div>
@endsection
