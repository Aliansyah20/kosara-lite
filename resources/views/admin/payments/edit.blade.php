@extends('layouts.admin')
@section('title', 'Admin · Edit Pembayaran')

@section('admin-content')
<h1 class="section-title h4 mb-3">Edit Pembayaran #{{ $payment->id }}</h1>
<div class="card-kosara p-4">
    <form method="POST" action="{{ route('admin.payments.update', $payment) }}" novalidate>
        @csrf @method('PUT')
        @include('partials.payment-form', ['payment' => $payment, 'contracts' => $contracts])
        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-emerald">Perbarui Pembayaran</button>
        </div>
    </form>
</div>
@endsection
