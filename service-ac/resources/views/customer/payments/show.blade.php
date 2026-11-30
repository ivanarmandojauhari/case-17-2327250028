@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@section('sidebar')
    @include('partials.customer-sidebar')
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h3 class="fw-bold mb-0"><i class="bi bi-receipt me-2"></i>Detail Pembayaran</h3>
        <a href="{{ route('customer.payments.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card card-stats p-4">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8"><span class="badge {{ $payment->statusBadge() }}">{{ ucfirst($payment->status) }}</span></dd>
                    <dt class="col-sm-4">Kode Pesanan</dt>
                    <dd class="col-sm-8"><a href="{{ route('customer.orders.show', $payment->order) }}">{{ $payment->order->order_code }}</a></dd>
                    <dt class="col-sm-4">Jumlah</dt>
                    <dd class="col-sm-8 fw-bold">Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</dd>
                    <dt class="col-sm-4">Metode</dt>
                    <dd class="col-sm-8">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</dd>
                    <dt class="col-sm-4">Bank / Wallet</dt>
                    <dd class="col-sm-8">{{ $payment->bank_name ?? '-' }}</dd>
                    <dt class="col-sm-4">Nomor Rekening</dt>
                    <dd class="col-sm-8">{{ $payment->account_number ?? '-' }}</dd>
                    <dt class="col-sm-4">Tanggal</dt>
                    <dd class="col-sm-8">{{ optional($payment->paid_at)->format('d M Y H:i') ?? '-' }}</dd>
                    @if($payment->admin_note)
                        <dt class="col-sm-4">Catatan Admin</dt>
                        <dd class="col-sm-8"><div class="alert alert-info py-2 mb-0">{{ $payment->admin_note }}</div></dd>
                    @endif
                </dl>

                @if($payment->status === 'rejected')
                    <div class="mt-3">
                        <a href="{{ route('customer.payments.create', $payment->order) }}" class="btn btn-warning">
                            <i class="bi bi-arrow-repeat me-1"></i> Kirim Ulang Konfirmasi
                        </a>
                    </div>
                @endif
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card card-stats p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-image me-2"></i>Bukti Pembayaran</h5>
                @if($payment->payment_proof)
                    <img src="{{ asset('storage/'.$payment->payment_proof) }}" class="img-fluid rounded" alt="Bukti Pembayaran">
                @else
                    <div class="text-muted small">Tidak ada bukti.</div>
                @endif
            </div>
        </div>
    </div>
@endsection
