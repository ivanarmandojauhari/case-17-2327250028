<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-lg-5">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
            <i class="bi bi-snow2" style="color: var(--cream); font-size: 1.6rem;"></i>
            <div>
                SERVICE<span style="color: var(--gold);">AC</span>
                <small>Jasa Service AC Palembang</small>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto d-none d-lg-flex">
                <li class="nav-item"><a class="nav-link px-3" href="{{ url('/') }}">Beranda</a></li>
                @auth
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link px-3" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link px-3" href="{{ route('admin.orders.index') }}">Pesanan</a></li>
                        <li class="nav-item"><a class="nav-link px-3" href="{{ route('admin.announcements.index') }}">Pengumuman</a></li>
                    @elseif(auth()->user()->isApproved())
                        <li class="nav-item"><a class="nav-link px-3" href="{{ route('customer.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link px-3" href="{{ route('customer.orders.index') }}">Pesanan</a></li>
                        <li class="nav-item"><a class="nav-link px-3" href="{{ route('customer.announcements.index') }}">Pengumuman</a></li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav ms-auto align-items-lg-center">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <span class="d-inline-flex align-items-center justify-content-center"
                                  style="width:36px;height:36px;border-radius:50%;background:var(--cream);color:var(--bg-deep);font-weight:700;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <div class="text-start d-none d-md-block">
                                <div style="line-height:1;">{{ auth()->user()->name }}</div>
                                <span class="badge-chip">{{ ucfirst(auth()->user()->role) }}</span>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if(auth()->user()->isAdmin())
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard Admin</a></li>
                            @elseif(auth()->user()->isApproved())
                                <li><a class="dropdown-item" href="{{ route('customer.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                            @else
                                <li><a class="dropdown-item" href="{{ route('registration.status') }}"><i class="bi bi-hourglass me-2"></i>Status Pendaftaran</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item" style="color: var(--danger);">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link px-3" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-light ms-lg-2" href="{{ route('register') }}">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
