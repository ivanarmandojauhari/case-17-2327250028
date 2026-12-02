@extends('layouts.app')

@section('title', 'Detail Pesanan '.$order->order_code)

@section('sidebar')
    @include('partials.customer-sidebar')
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h3 class="fw-bold mb-0"><i class="bi bi-receipt me-2"></i>Pesanan {{ $order->order_code }}</h3>
        <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-stats p-4">
                <h5 class="fw-bold mb-3">Informasi Pesanan</h5>
                <dl class="row mb-0">
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8"><span class="badge {{ $order->statusBadge() }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span></dd>

                    <dt class="col-sm-4">Jenis Layanan</dt>
                    <dd class="col-sm-8">{{ ucfirst(str_replace('_', ' ', $order->service_type)) }}</dd>

                    <dt class="col-sm-4">Tipe AC</dt>
                    <dd class="col-sm-8">{{ $order->acTypeLabel() }}</dd>

                    <dt class="col-sm-4">Merek AC</dt>
                    <dd class="col-sm-8">{{ $order->ac_brand ?? '-' }} ({{ $order->ac_unit_count }} unit)</dd>

                    <dt class="col-sm-4">Jadwal</dt>
                    <dd class="col-sm-8">{{ $order->scheduled_at->format('d M Y H:i') }}</dd>

                    <dt class="col-sm-4">Alamat</dt>
                    <dd class="col-sm-8">{{ $order->service_address }}</dd>

                    <dt class="col-sm-4">Deskripsi Masalah</dt>
                    <dd class="col-sm-8">{{ $order->problem_description }}</dd>

                    <dt class="col-sm-4">Estimasi Biaya</dt>
                    <dd class="col-sm-8 fw-bold text-primary">Rp {{ number_format((float) $order->estimated_cost, 0, ',', '.') }}</dd>

                    @if($order->admin_note)
                        <dt class="col-sm-4">Catatan Admin</dt>
                        <dd class="col-sm-8"><div class="alert alert-info py-2 mb-0">{{ $order->admin_note }}</div></dd>
                    @endif
                </dl>
            </div>

            @if($order->payment)
                <div class="card card-stats p-4 mt-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-credit-card me-2"></i>Pembayaran</h5>
                    @include('partials.payment-status-alert', [
                        'payment' => $order->payment,
                        'audience' => 'customer',
                        'retryUrl' => route('customer.payments.create', $order),
                    ])
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8"><span class="badge {{ $order->payment->statusBadge() }}">{{ ucfirst($order->payment->status) }}</span></dd>
                        <dt class="col-sm-4">Jumlah</dt>
                        <dd class="col-sm-8">Rp {{ number_format((float) $order->payment->amount, 0, ',', '.') }}</dd>
                        <dt class="col-sm-4">Metode</dt>
                        <dd class="col-sm-8">{{ ucfirst(str_replace('_', ' ', $order->payment->payment_method)) }}</dd>
                    </dl>
                    <div class="mt-3">
                        <a href="{{ route('customer.payments.show', $order->payment) }}" class="btn btn-sm btn-outline-primary">Lihat Detail Pembayaran</a>
                    </div>
                </div>
            @elseif(in_array($order->status, ['approved', 'in_progress', 'completed']))
                <div class="card card-stats p-4 mt-4 border-start border-4 border-primary">
                    <h5 class="fw-bold mb-2"><i class="bi bi-cash-coin me-2"></i>Konfirmasi Pembayaran</h5>
                    <p class="text-muted">Pesanan Anda telah disetujui. Silakan lakukan konfirmasi pembayaran.</p>
                    <a href="{{ route('customer.payments.create', $order) }}" class="btn btn-primary"><i class="bi bi-upload me-1"></i>Konfirmasi Pembayaran</a>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card card-stats p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-image me-2"></i>Foto Kondisi AC</h5>
                @if($order->ac_photo)
                    <img src="{{ asset('storage/'.$order->ac_photo) }}" class="img-fluid rounded" alt="Foto AC">
                @else
                    <div class="text-muted small">Tidak ada foto.</div>
                @endif
            </div>
            <div class="card card-stats p-4 mt-4">
                <h6 class="fw-bold">Linimasa</h6>
                <div class="small text-muted">
                    <div><i class="bi bi-circle-fill text-success me-2"></i> Dibuat: {{ $order->created_at->format('d M Y H:i') }}</div>
                    <div class="mt-1"><i class="bi bi-circle-fill text-primary me-2"></i> Update terakhir: {{ $order->updated_at->format('d M Y H:i') }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
