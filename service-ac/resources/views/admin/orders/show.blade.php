@extends('layouts.app')

@section('title', 'Detail Pesanan '.$order->order_code)

@section('sidebar')
    @include('partials.admin-sidebar')
@endsection

@section('content')
    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left me-1"></i>Kembali</a>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-stats p-4">
                <h4 class="fw-bold mb-3">{{ $order->order_code }}</h4>
                <dl class="row mb-0">
                    <dt class="col-sm-4">Pelanggan</dt><dd class="col-sm-8">{{ $order->user->name }} ({{ $order->user->email }})</dd>
                    <dt class="col-sm-4">Telepon</dt><dd class="col-sm-8">{{ $order->user->phone }}</dd>
                    <dt class="col-sm-4">Jenis</dt><dd class="col-sm-8">{{ $order->serviceTypeLabel() }}</dd>
                    <dt class="col-sm-4">Tipe AC</dt><dd class="col-sm-8">{{ $order->acTypeLabel() }}</dd>
                    <dt class="col-sm-4">Merek / Unit</dt><dd class="col-sm-8">{{ $order->ac_brand ?? '-' }} / {{ $order->ac_unit_count }} unit</dd>
                    <dt class="col-sm-4">Jadwal</dt><dd class="col-sm-8">{{ $order->scheduled_at->format('d M Y H:i') }}</dd>
                    <dt class="col-sm-4">Alamat</dt><dd class="col-sm-8">{{ $order->service_address }}</dd>
                    <dt class="col-sm-4">Deskripsi</dt><dd class="col-sm-8">{{ $order->problem_description }}</dd>
                    <dt class="col-sm-4">Status</dt><dd class="col-sm-8"><span class="badge {{ $order->statusBadge() }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span></dd>
                    <dt class="col-sm-4">Estimasi</dt><dd class="col-sm-8">Rp {{ number_format((float) $order->estimated_cost, 0, ',', '.') }}</dd>
                    @if($order->admin_note)
                        <dt class="col-sm-4">Catatan Admin</dt>
                        <dd class="col-sm-8"><div class="alert alert-info py-2 mb-0">{{ $order->admin_note }}</div></dd>
                    @endif
                </dl>
            </div>

            @if($order->payment)
                <div class="card card-stats p-4 mt-4">
                    <h5 class="fw-bold mb-3">Pembayaran</h5>
                    <p>Status: <span class="badge {{ $order->payment->statusBadge() }}">{{ ucfirst($order->payment->status) }}</span></p>
                    <p>Jumlah: Rp {{ number_format((float) $order->payment->amount, 0, ',', '.') }}</p>
                    <a href="{{ route('admin.payments.show', $order->payment) }}" class="btn btn-sm btn-outline-primary">Lihat Detail Pembayaran</a>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card card-stats p-3 mb-3">
                <h6 class="fw-bold">Foto Kondisi AC</h6>
                @if($order->ac_photo)
                    <a href="{{ asset('storage/'.$order->ac_photo) }}" target="_blank">
                        <img src="{{ asset('storage/'.$order->ac_photo) }}" class="img-fluid rounded" alt="Foto AC">
                    </a>
                @else
                    <div class="text-muted small">Tidak ada foto.</div>
                @endif
            </div>

            @if($order->status === 'pending')
                <div class="card card-stats p-3 mb-3">
                    <h6 class="fw-bold">Setujui Pesanan</h6>
                    <form method="POST" action="{{ route('admin.orders.approve', $order) }}">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small">Estimasi Biaya</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: var(--bg-deep); border-color: var(--border); color: var(--cream);">Rp</span>
                                <input type="text" inputmode="numeric" name="estimated_cost" value="{{ old('estimated_cost') }}" class="form-control money-input" placeholder="300.000" required>
                            </div>
                            <div class="form-text">Ketik angka biasa atau singkatan: <code>300rb</code>, <code>1.5jt</code>.</div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Catatan (opsional)</label>
                            <textarea name="admin_note" rows="2" class="form-control"></textarea>
                        </div>
                        <button class="btn btn-success w-100"><i class="bi bi-check-circle me-1"></i>Setujui</button>
                    </form>
                </div>

                <div class="card card-stats p-3">
                    <h6 class="fw-bold">Tolak Pesanan</h6>
                    <form method="POST" action="{{ route('admin.orders.reject', $order) }}">
                        @csrf
                        <div class="mb-2">
                            <textarea name="admin_note" rows="2" class="form-control" placeholder="Alasan penolakan" required></textarea>
                        </div>
                        <button class="btn btn-danger w-100"><i class="bi bi-x-circle me-1"></i>Tolak</button>
                    </form>
                </div>
            @elseif(in_array($order->status, ['approved', 'in_progress']) && $order->payment?->status === 'approved')
                <div class="card card-stats p-3">
                    <h6 class="fw-bold">Ubah Status</h6>
                    <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}">
                        @csrf
                        <select name="status" class="form-select mb-2" required>
                            @if($order->status === 'approved')
                                <option value="in_progress">Dikerjakan</option>
                            @else
                                <option value="completed">Selesai</option>
                            @endif
                        </select>
                        @error('status')
                            <div class="text-danger small mb-2">{{ $message }}</div>
                        @enderror
                        <button class="btn btn-primary w-100"><i class="bi bi-arrow-repeat me-1"></i>Perbarui</button>
                    </form>
                </div>
            @elseif(in_array($order->status, ['approved', 'in_progress']))
                <div class="card card-stats p-3">
                    <h6 class="fw-bold">Status Belum Bisa Diperbarui</h6>
                    <div class="text-muted small">
                        @if(!$order->payment)
                            Menunggu pelanggan mengirim konfirmasi pembayaran.
                        @elseif($order->payment->status === 'pending')
                            Menunggu admin menyetujui pembayaran.
                        @else
                            Pembayaran ditolak. Menunggu pelanggan mengirim ulang konfirmasi pembayaran.
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
