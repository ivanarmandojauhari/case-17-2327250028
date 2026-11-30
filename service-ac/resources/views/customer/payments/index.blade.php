@extends('layouts.app')

@section('title', 'Daftar Pembayaran')

@section('sidebar')
    @include('partials.customer-sidebar')
@endsection

@section('content')
    <h3 class="fw-bold mb-4"><i class="bi bi-credit-card me-2"></i>Riwayat Pembayaran</h3>

    <div class="card card-stats">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Jumlah</th>
                        <th>Metode</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td class="fw-semibold">{{ $payment->order->order_code }}</td>
                            <td>Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                            <td>{{ optional($payment->paid_at)->format('d M Y H:i') ?? '-' }}</td>
                            <td><span class="badge {{ $payment->statusBadge() }}">{{ ucfirst($payment->status) }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('customer.payments.show', $payment) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $payments->links() }}</div>
@endsection
