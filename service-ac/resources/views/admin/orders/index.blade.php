@extends('layouts.app')

@section('title', 'Verifikasi Pesanan')

@section('sidebar')
    @include('partials.admin-sidebar')
@endsection

@section('content')
    <h3 class="fw-bold mb-4"><i class="bi bi-wrench me-2"></i>Verifikasi Pesanan</h3>

    <div class="btn-group mb-3 flex-wrap">
        @foreach(['all'=>'Semua','pending'=>'Menunggu','approved'=>'Disetujui','rejected'=>'Ditolak','in_progress'=>'Dikerjakan','completed'=>'Selesai'] as $k=>$v)
            <a href="{{ route('admin.orders.index', ['status' => $k]) }}" class="btn btn-sm {{ $status === $k ? 'btn-primary' : 'btn-outline-primary' }}">{{ $v }}</a>
        @endforeach
    </div>

    <div class="card card-stats">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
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
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->serviceTypeLabel() }}</td>
                            <td>{{ $order->acTypeLabel() }}</td>
                            <td>{{ $order->scheduled_at->format('d M Y H:i') }}</td>
                            <td>Rp {{ number_format((float) $order->estimated_cost, 0, ',', '.') }}</td>
                            <td><span class="badge {{ $order->statusBadge() }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
@endsection
