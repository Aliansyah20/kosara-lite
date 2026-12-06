<nav class="navbar navbar-expand-lg navbar-kosara sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <span class="brand-mark">K</span>
            <span class="brand-name">
                {{ config('kosara.brand') }}
                <small>KOS SAHABAT RAKYAT</small>
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('kos.index') }}">Cari Kos</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('my.contracts') }}">Kontrak Saya</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('my.payments') }}">Pembayaran Saya</a></li>
                @endauth
            </ul>
            <ul class="navbar-nav mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-emerald btn-sm px-3" href="{{ route('register') }}">Daftar</a></li>
                @else
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item"><a class="btn btn-gold btn-sm px-3" href="{{ route('admin.dashboard') }}">Admin Panel</a></li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ auth()->user()->name }}
                            <span class="badge bg-secondary ms-1">{{ auth()->user()->role }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
