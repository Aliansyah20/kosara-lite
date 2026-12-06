@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="auth-wrap">
    <div class="card-kosara p-4 p-md-5">
        <div class="text-center mb-4">
            <span class="brand-mark mx-auto mb-2" style="width:56px;height:56px;font-size:1.4rem;">K</span>
            <h1 class="section-title h4 mb-1">Masuk ke KOSARA</h1>
            <p class="text-muted small mb-0">Halaman admin &amp; penghuni</p>
        </div>

        <form method="POST" action="{{ route('login.attempt') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold">Username <span class="required-mark">*</span></label>
                <input type="text" id="username" name="username" value="{{ old('username') }}"
                       class="form-control @error('username') is-invalid @enderror"
                       placeholder="admin" required minlength="3" maxlength="50" autocomplete="username" autofocus>
                @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password <span class="required-mark">*</span></label>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="••••••••" required autocomplete="current-password">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                <label class="form-check-label small" for="remember">Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-emerald w-100">Masuk</button>
        </form>

        <hr class="my-4">
        <p class="text-center small text-muted mb-0">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai penghuni</a>
        </p>
    </div>
</div>
@endsection
