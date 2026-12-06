<footer class="footer-kosara mt-5 pt-4 pb-3">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="brand-mark" style="background:#C3A46B;color:#18332F;">K</span>
                    <span class="brand-name" style="color:#F2EDE3;">
                        {{ config('kosara.brand') }}
                        <small style="color:#C3A46B;">KOS SAHABAT RAKYAT</small>
                    </span>
                </div>
                <p class="mb-1" style="opacity:.85;">{{ config('kosara.tagline') }}</p>
                <p class="mb-0 small" style="opacity:.75;">
                    {{ config('kosara.brand_full') }} — aplikasi pencarian, penyewaan &amp; pengelolaan kos (kos-kosan).
                </p>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="fw-bold text-uppercase small mb-3" style="letter-spacing:1px;color:#C3A46B;">Menu</h6>
                <ul class="list-unstyled mb-0 small">
                    <li class="mb-2"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="mb-2"><a href="{{ route('kos.index') }}">Cari Kos</a></li>
                    <li class="mb-2"><a href="{{ route('login') }}">Masuk Admin</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6 class="fw-bold text-uppercase small mb-3" style="letter-spacing:1px;color:#C3A46B;">Fitur</h6>
                <ul class="list-unstyled mb-0 small">
                    <li class="mb-2">Pengelolaan Data Kos &amp; Kamar (CRUD)</li>
                    <li class="mb-2">Transaksi Sewa &amp; Pembayaran</li>
                    <li class="mb-2">Laporan &amp; Rekapitulasi</li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="fw-bold text-uppercase small mb-3" style="letter-spacing:1px;color:#C3A46B;">Kontak</h6>
                <p class="small mb-0" style="opacity:.85;">Email: halo@kosara.local<br>Telepon: (022) 1234-5678</p>
            </div>
        </div>

        {{-- Identitas mahasiswa (syarat wajib UTS) --}}
        <div class="identity mt-4 pt-3 small">
            <div class="row g-2 align-items-start">
                <div class="col-md-8">
                    <div class="fw-semibold mb-1">Identitas Mahasiswa:</div>
                    @foreach(config('kosara.students', [config('kosara.student')]) as $s)
                        <div>
                            NIM: <strong>{{ $s['nim'] ?? '' }}</strong> ·
                            Nama: <strong>{{ $s['name'] ?? '' }}</strong> ·
                            Kelas: <strong>{{ $s['class'] ?? '' }}</strong>
                        </div>
                    @endforeach
                </div>
                <div class="col-md-4 text-md-end" style="opacity:.8;">
                    &copy; {{ date('Y') }} {{ config('kosara.brand') }}.
                </div>
            </div>
        </div>
    </div>
</footer>
