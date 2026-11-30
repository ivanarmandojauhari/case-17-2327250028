<div class="mb-3 px-2">
    <span class="brand-mark" style="font-size: 0.65rem; color: var(--gold);">Admin</span>
    <div class="hero-title" style="font-size: 1.4rem;"><em>Control</em></div>
</div>
<ul class="nav flex-column px-1">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
            <i class="bi bi-person-check me-2"></i> Verifikasi Pelanggan
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
            <i class="bi bi-wrench me-2"></i> Verifikasi Pesanan
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" href="{{ route('admin.payments.index') }}">
            <i class="bi bi-credit-card me-2"></i> Verifikasi Pembayaran
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}" href="{{ route('admin.announcements.index') }}">
            <i class="bi bi-megaphone me-2"></i> Kelola Pengumuman
        </a>
    </li>
</ul>
