@extends('layouts.admin')
@section('title', 'Admin · Catat Pembayaran')

@section('admin-content')
<h1 class="section-title h4 mb-3">Catat Pembayaran</h1>
<div class="card-kosara p-4">
    <form method="POST" action="{{ route('admin.payments.store') }}" novalidate>
        @csrf
        @include('partials.payment-form', ['payment' => null, 'contracts' => $contracts, 'selectedContract' => $selectedContract ?? null])
        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-emerald">Simpan Pembayaran</button>
        </div>
    </form>
</div>
@endsection
