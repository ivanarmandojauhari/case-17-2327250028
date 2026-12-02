@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@section('sidebar')
    @include('partials.admin-sidebar')
@endsection

@section('content')
    <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left me-1"></i>Kembali</a>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card card-stats p-4">
                <h4 class="fw-bold mb-3">Pembayaran #{{ $payment->id }}</h4>
                @include('partials.payment-status-alert', [
                    'payment' => $payment,
                    'audience' => 'admin',
                ])
                <dl class="row mb-0">
                    <dt class="col-sm-4">Pesanan</dt>
                    <dd class="col-sm-8"><a href="{{ route('admin.orders.show', $payment->order) }}">{{ $payment->order->order_code }}</a></dd>
                    <dt class="col-sm-4">Tipe AC</dt><dd class="col-sm-8">{{ $payment->order->acTypeLabel() }}</dd>
                    <dt class="col-sm-4">Pelanggan</dt><dd class="col-sm-8">{{ $payment->user->name }} ({{ $payment->user->email }})</dd>
                    <dt class="col-sm-4">Jumlah</dt><dd class="col-sm-8 fw-bold">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</dd>
                    <dt class="col-sm-4">Metode</dt><dd class="col-sm-8">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</dd>
                    <dt class="col-sm-4">Bank / Wallet</dt><dd class="col-sm-8">{{ $payment->bank_name ?? '-' }}</dd>
                    <dt class="col-sm-4">Rekening</dt><dd class="col-sm-8">{{ $payment->account_number ?? '-' }}</dd>
                    <dt class="col-sm-4">Tanggal</dt><dd class="col-sm-8">{{ optional($payment->paid_at)->format('d M Y H:i') ?? '-' }}</dd>
                    <dt class="col-sm-4">Status</dt><dd class="col-sm-8"><span class="badge {{ $payment->statusBadge() }}">{{ ucfirst($payment->status) }}</span></dd>
                </dl>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card card-stats p-3 mb-3">
                <h6 class="fw-bold">Bukti Pembayaran</h6>
                @if($payment->payment_proof)
                    <a href="{{ asset('storage/'.$payment->payment_proof) }}" target="_blank">
                        <img src="{{ asset('storage/'.$payment->payment_proof) }}" class="img-fluid rounded" alt="Bukti Pembayaran">
                    </a>
                @else
                    <div class="text-muted small">Tidak ada bukti.</div>
                @endif
            </div>

            @if($payment->status === 'pending')
                <div class="card card-stats p-3 mb-3">
                    <h6 class="fw-bold">Setujui Pembayaran</h6>
                    <form method="POST" action="{{ route('admin.payments.approve', $payment) }}">
                        @csrf
                        <button class="btn btn-success w-100"><i class="bi bi-check-circle me-1"></i>Setujui</button>
                    </form>
                </div>
                <div class="card card-stats p-3">
                    <h6 class="fw-bold">Tolak Pembayaran</h6>
                    <form method="POST" action="{{ route('admin.payments.reject', $payment) }}">
                        @csrf
                        <div class="mb-2">
                            <textarea name="admin_note" rows="2" class="form-control" placeholder="Alasan penolakan" required></textarea>
                        </div>
                        <button class="btn btn-danger w-100"><i class="bi bi-x-circle me-1"></i>Tolak</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection
