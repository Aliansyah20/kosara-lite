@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="auth-wrap" style="max-width:520px;">
    <div class="card-kosara p-4 p-md-5">
        <h1 class="section-title h4 mb-1 text-center">Daftar Akun Penghuni</h1>
        <p class="text-muted small text-center mb-4">Buat akun untuk mengajukan sewa &amp; memantau pembayaran. (Akun admin hanya dibuat oleh sistem.)</p>

        <form method="POST" action="{{ route('register.store') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="required-mark">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror"
                       required minlength="3" maxlength="100" placeholder="Nama Anda">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold">Username <span class="required-mark">*</span></label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror"
                       required minlength="3" maxlength="50" pattern="[A-Za-z0-9_\-]+" placeholder="username"
                       title="Hanya huruf, angka, - dan _">
                @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email <span class="text-muted small">(opsional)</span></label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror"
                       maxlength="150" placeholder="nama@email.com">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label fw-semibold">No. Telepon <span class="text-muted small">(opsional)</span></label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror"
                       maxlength="30" pattern="[0-9+\-\s]{6,30}" placeholder="0812xxxxxxx" title="Hanya angka, +, -, spasi">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password <span class="required-mark">*</span></label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror"
                       required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter, ada huruf &amp; angka">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password <span class="required-mark">*</span></label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                       required minlength="8" autocomplete="new-password" placeholder="Ulangi password">
            </div>
            <button type="submit" class="btn btn-emerald w-100">Daftar</button>
        </form>

        <hr class="my-4">
        <p class="text-center small text-muted mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
</div>
@endsection
