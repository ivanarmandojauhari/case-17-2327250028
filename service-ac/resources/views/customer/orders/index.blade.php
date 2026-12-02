@extends('layouts.app')

@section('title', 'Pesanan Service')

@section('sidebar')
    @include('partials.customer-sidebar')
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h3 class="fw-bold mb-0"><i class="bi bi-wrench me-2"></i>Daftar Pesanan</h3>
        <a href="{{ route('customer.orders.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Pesan Service Baru
        </a>
    </div>

    <div class="card card-stats">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Jenis</th>
                        <th>Tipe AC</th>
                        <th>Jadwal</th>
                        <th>Estimasi</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="fw-semibold">{{ $order->order_code }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $order->service_type)) }}</td>
                            <td>{{ $order->acTypeLabel() }}</td>
                            <td>{{ $order->scheduled_at->format('d M Y H:i') }}</td>
                            <td>Rp {{ number_format((float) $order->estimated_cost, 0, ',', '.') }}</td>
                            <td><span class="badge {{ $order->statusBadge() }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($order->status === 'pending')
                                    <form method="POST" action="{{ route('customer.orders.destroy', $order) }}" class="d-inline" onsubmit="return confirm('Batalkan pesanan ini?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pesanan. Klik tombol "Pesan Service Baru" untuk mulai memesan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $orders->links() }}</div>
@endsection
