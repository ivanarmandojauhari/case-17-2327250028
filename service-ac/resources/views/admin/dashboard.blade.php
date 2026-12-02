@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('sidebar')
    @include('partials.admin-sidebar')
@endsection

@section('content')
    <div class="mb-4">
        <span class="brand-mark" style="font-size: 0.7rem; color: var(--gold);">Control Center</span>
        <h2 class="hero-title mt-1" style="font-size: 2.2rem;"><em>Dashboard Admin</em></h2>
    </div>

    @if($stats['pending_users'] > 0 || $stats['pending_orders'] > 0 || $stats['pending_payments'] > 0)
        <div class="alert alert-warning shadow-sm">
            <i class="bi bi-bell-fill me-2"></i>
            <strong>Perhatian:</strong>
            Terdapat
            @if($stats['pending_users']){{ $stats['pending_users'] }} pendaftaran, @endif
            @if($stats['pending_orders']){{ $stats['pending_orders'] }} pesanan, @endif
            @if($stats['pending_payments']){{ $stats['pending_payments'] }} pembayaran @endif
            yang menunggu verifikasi.
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-4">
            <div class="card card-stats p-3">
                <div class="text-muted small">Pendaftaran Baru</div>
                <div class="h3 fw-bold text-warning mb-0">{{ $stats['pending_users'] }}</div>
                <div class="small text-muted">Total pelanggan: {{ $stats['total_customers'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card card-stats p-3">
                <div class="text-muted small">Pesanan Menunggu</div>
                <div class="h3 fw-bold text-info mb-0">{{ $stats['pending_orders'] }}</div>
                <div class="small text-muted">Total pesanan: {{ $stats['total_orders'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card card-stats p-3">
                <div class="text-muted small">Pembayaran Menunggu</div>
                <div class="h3 fw-bold text-danger mb-0">{{ $stats['pending_payments'] }}</div>
                <div class="small text-muted">Disetujui: {{ $stats['approved_payments'] }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card card-stats p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Pesanan Terbaru</h5>
                    <a href="{{ route('admin.orders.index') }}" class="small">Lihat semua &raquo;</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Kode</th><th>Pelanggan</th><th>Tipe AC</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse($latestOrders as $order)
                                <tr>
                                    <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_code }}</a></td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>{{ $order->acTypeLabel() }}</td>
                                    <td><span class="badge {{ $order->statusBadge() }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">Belum ada pesanan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card card-stats p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Pembayaran Terbaru</h5>
                    <a href="{{ route('admin.payments.index') }}" class="small">Lihat semua &raquo;</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Pesanan</th><th>Jumlah</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse($latestPayments as $payment)
                                <tr>
                                    <td><a href="{{ route('admin.payments.show', $payment) }}">{{ $payment->order->order_code }}</a></td>
                                    <td>Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                                    <td><span class="badge {{ $payment->statusBadge() }}">{{ ucfirst($payment->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">Belum ada pembayaran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
