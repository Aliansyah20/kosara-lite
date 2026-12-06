@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
{{-- HERO --}}
<section class="hero p-4 p-md-5 mb-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge bg-warning text-dark mb-3">KOSARA · Kos Sahabat Rakyat</span>
            <h1 class="display-5 mb-3">Temukan Kos, Temukan Kenyamanan.</h1>
            <p class="lead mb-4" style="opacity:.9;">
                Platform pencarian, penyewaan, dan pengelolaan kos (kos-kosan). Cari kamar yang cocok,
                ajukan sewa, dan kelola pembayaran — semua dalam satu tempat.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('kos.index') }}" class="btn btn-gold btn-lg">Cari Kos Sekarang</a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Daftar Gratis</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-lg">Dashboard Saya</a>
                @endguest
            </div>
        </div>
        <div class="col-lg-5">
            <div class="rounded-4 p-4" style="background:rgba(242,237,227,.10); border:1px solid rgba(242,237,227,.2);">
                <form action="{{ route('kos.index') }}" method="GET" class="needs-validation">
                    <label class="form-label fw-semibold mb-2">Cari kos...</label>
                    <div class="input-group input-group-lg mb-2">
                        <input type="text" name="q" class="form-control" placeholder="Nama kos / kota / alamat" maxlength="100">
                        <button class="btn btn-gold" type="submit">Cari</button>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <select name="type" class="form-select form-select-sm" aria-label="Tipe kos">
                                <option value="">Semua tipe</option>
                                <option value="putra">Putra</option>
                                <option value="putri">Putri</option>
                                <option value="campur">Campur</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <button type="submit" class="btn btn-outline-light btn-sm w-100">Filter</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- STATS --}}
<section class="mb-5">
    <div class="row g-3">
        <div class="col-6 col-lg-3"><div class="stat-card text-center"><div class="stat-num">{{ $stats['kos'] }}</div><div class="stat-label">Kos Terdaftar</div></div></div>
        <div class="col-6 col-lg-3"><div class="stat-card text-center"><div class="stat-num">{{ $stats['rooms'] }}</div><div class="stat-label">Total Kamar</div></div></div>
        <div class="col-6 col-lg-3"><div class="stat-card text-center"><div class="stat-num">{{ $stats['available'] }}</div><div class="stat-label">Kamar Tersedia</div></div></div>
        <div class="col-6 col-lg-3"><div class="stat-card text-center"><div class="stat-num">{{ $stats['cities'] }}</div><div class="stat-label">Kota</div></div></div>
    </div>
</section>

{{-- FEATURES --}}
<section class="mb-5">
    <h2 class="section-title h3 mb-1 text-center">Kenapa memilih KOSARA?</h2>
    <p class="text-center text-muted mb-4">Sewa kos jadi lebih mudah, transparan, dan terkelola.</p>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card-kosara p-4 h-100 text-center">
                <div class="feature-icon mx-auto mb-3">K</div>
                <h5 class="fw-bold">Katalog Kos Lengkap</h5>
                <p class="text-muted mb-0">Lihat foto, fasilitas, harga, dan ketersediaan kamar secara real-time. Filter putra/putri/campur.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-kosara p-4 h-100 text-center">
                <div class="feature-icon mx-auto mb-3">R</div>
                <h5 class="fw-bold">Penyewaan &amp; Kontrak</h5>
                <p class="text-muted mb-0">Ajukan sewa kamar, tentukan durasi, dan pantau status kontrak (menunggu, disetujui, selesai).</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-kosara p-4 h-100 text-center">
                <div class="feature-icon mx-auto mb-3">P</div>
                <h5 class="fw-bold">Pembayaran &amp; Laporan</h5>
                <p class="text-muted mb-0">Catat pembayaran, verifikasi, dan lihat rekapitulasi pendapatan &amp; okupansi untuk pemilik kos.</p>
            </div>
        </div>
    </div>
</section>

{{-- FEATURED KOS --}}
<section class="mb-4">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 class="section-title h3 mb-0">Kos Pilihan</h2>
        <a href="{{ route('kos.index') }}" class="btn btn-outline-emerald btn-sm">Lihat Semua</a>
    </div>
    @if($featured->isEmpty())
        <div class="alert alert-info">Belum ada kos terdaftar.</div>
    @else
        <div class="row g-4">
            @foreach($featured as $kos)
                @include('partials.kos-card', ['kos' => $kos])
            @endforeach
        </div>
    @endif
</section>

{{-- CTA admin --}}
<section class="card-kosara p-4 p-md-5 mb-5" style="background:var(--ivory);">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <h3 class="fw-bold mb-1" style="color:var(--emerald);">Pemilik kos? Kelola kos Anda di sini.</h3>
            <p class="text-muted mb-0">Masuk sebagai admin untuk mengelola data kos, kamar, kontrak sewa, pembayaran, dan melihat laporan.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('login') }}" class="btn btn-emerald">Masuk ke Halaman Admin</a>
        </div>
    </div>
</section>
@endsection
