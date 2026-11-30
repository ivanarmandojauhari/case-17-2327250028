<div class="mb-3 px-2">
    <span class="brand-mark" style="font-size: 0.65rem; color: var(--gold);">Pelanggan</span>
    <div class="hero-title" style="font-size: 1.4rem;"><em>Menu</em></div>
</div>
<ul class="nav flex-column px-1">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('customer.orders.*') ? 'active' : '' }}" href="{{ route('customer.orders.index') }}">
            <i class="bi bi-wrench me-2"></i> Pesanan Service
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('customer.payments.*') ? 'active' : '' }}" href="{{ route('customer.payments.index') }}">
            <i class="bi bi-credit-card me-2"></i> Pembayaran
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('customer.announcements.*') ? 'active' : '' }}" href="{{ route('customer.announcements.index') }}">
            <i class="bi bi-megaphone me-2"></i> Pengumuman
        </a>
    </li>
</ul>
