@extends('layouts.app')

@section('title', 'Dashboard Pelanggan')

@section('sidebar')
    @include('partials.customer-sidebar')
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <span class="brand-mark" style="font-size: 0.7rem; color: var(--gold);">Dashboard</span>
            <h2 class="hero-title mt-1" style="font-size: 2.2rem;">
                Halo, <em>{{ auth()->user()->name }}</em>
            </h2>
            <p class="text-muted mb-0">Selamat datang kembali di AC Care Club.</p>
        </div>
        <a href="{{ route('customer.orders.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Pesan Service Baru
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card card-stats p-3">
                <div class="text-muted small">Total Pesanan</div>
                <div class="h3 fw-bold text-primary mb-0">{{ $stats['total_orders'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card card-stats p-3">
                <div class="text-muted small">Menunggu Verifikasi</div>
                <div class="h3 fw-bold text-warning mb-0">{{ $stats['pending_orders'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card card-stats p-3">
                <div class="text-muted small">Pesanan Selesai</div>
                <div class="h3 fw-bold text-success mb-0">{{ $stats['completed_orders'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card card-stats p-3">
                <div class="text-muted small">Pembayaran Tertunda</div>
                <div class="h3 fw-bold text-danger mb-0">{{ $stats['pending_payments'] }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card card-stats p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Pesanan Terbaru</h5>
                    <a href="{{ route('customer.orders.index') }}" class="small">Lihat semua &raquo;</a>
                </div>
                @forelse($recentOrders as $order)
                    <a href="{{ route('customer.orders.show', $order) }}" class="d-flex justify-content-between align-items-center border-bottom py-2 text-decoration-none text-dark">
                        <div>
                            <div class="fw-semibold">{{ $order->order_code }}</div>
                            <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $order->service_type)) }} &middot; {{ $order->acTypeLabel() }} &middot; {{ $order->scheduled_at->format('d M Y H:i') }}</small>
                        </div>
                        <span class="badge {{ $order->statusBadge() }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                    </a>
                @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-inbox display-6"></i>
                        <p class="mb-0 mt-2">Belum ada pesanan.</p>
                    </div>
                @endforelse
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card card-stats p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-megaphone me-1"></i> Pengumuman</h5>
                    <a href="{{ route('customer.announcements.index') }}" class="small">Lihat semua &raquo;</a>
                </div>
                @forelse($announcements as $announcement)
                    <a href="{{ route('customer.announcements.show', $announcement) }}" class="d-block border-bottom py-2 text-decoration-none text-dark">
                        <div class="fw-semibold">{{ $announcement->title }}</div>
                        <small class="text-muted">{{ \Illuminate\Support\Str::limit($announcement->content, 60) }}</small>
                    </a>
                @empty
                    <div class="text-muted text-center py-3">Belum ada pengumuman.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
