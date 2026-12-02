@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran')

@section('sidebar')
    @include('partials.customer-sidebar')
@endsection

@section('content')
    <h3 class="fw-bold mb-4"><i class="bi bi-cash-coin me-2"></i>Konfirmasi Pembayaran</h3>
    <div class="alert alert-info d-flex align-items-start gap-2" role="status">
        <i class="bi bi-info-circle-fill mt-1"></i>
        <div>Nominal pembayaran mengikuti estimasi admin. Setelah konfirmasi dikirim, pembayaran menunggu verifikasi admin.</div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card card-stats p-4">
                <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                <dl class="row small mb-0">
                    <dt class="col-5">Kode</dt><dd class="col-7">{{ $order->order_code }}</dd>
                    <dt class="col-5">Jenis</dt><dd class="col-7">{{ ucfirst(str_replace('_', ' ', $order->service_type)) }}</dd>
                    <dt class="col-5">Tipe AC</dt><dd class="col-7">{{ $order->acTypeLabel() }}</dd>
                    <dt class="col-5">Estimasi</dt><dd class="col-7 fw-bold text-primary">Rp {{ number_format((float) $order->estimated_cost, 0, ',', '.') }}</dd>
                    <dt class="col-5">Jadwal</dt><dd class="col-7">{{ $order->scheduled_at->format('d M Y H:i') }}</dd>
                </dl>

                <hr>
                <h6 class="fw-bold">Rekening Tujuan</h6>
                <ul class="list-unstyled small mb-0">
                    <li><i class="bi bi-bank me-2 text-primary"></i>BCA &mdash; <code>1234567890</code> a.n. ServiceAC</li>
                    <li><i class="bi bi-bank me-2 text-primary"></i>Mandiri &mdash; <code>9876543210</code> a.n. ServiceAC</li>
                    <li><i class="bi bi-wallet2 me-2 text-primary"></i>OVO / DANA &mdash; <code>081234567890</code></li>
                </ul>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card card-stats p-4">
                <form method="POST" action="{{ route('customer.payments.store', $order) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Jumlah Dibayar</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: var(--bg-deep); border-color: var(--border); color: var(--cream);">Rp</span>
                                <input type="text" value="{{ number_format((float) $order->estimated_cost, 0, ',', '.') }}" class="form-control" readonly aria-describedby="payment-amount-help">
                            </div>
                            <div id="payment-amount-help" class="form-text">Jumlah pembayaran mengikuti estimasi yang ditetapkan admin dan tidak dapat diubah.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                                <option value="transfer_bank" {{ old('payment_method') == 'transfer_bank' ? 'selected' : '' }}>Transfer Bank</option>
                                <option value="e_wallet" {{ old('payment_method') == 'e_wallet' ? 'selected' : '' }}>E-Wallet</option>
                                <option value="tunai" {{ old('payment_method') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Bank / E-Wallet</label>
                            <input type="text" name="bank_name" value="{{ old('bank_name') }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor Rekening / Akun</label>
                            <input type="text" name="account_number" value="{{ old('account_number') }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Bukti Pembayaran</label>
                            <input type="file" name="payment_proof" accept="image/*" class="form-control @error('payment_proof') is-invalid @enderror" required>
                            <div class="form-text">Upload screenshot/foto struk pembayaran (JPG/PNG/WEBP, maks. 2 MB).</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-upload me-1"></i>Kirim Konfirmasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
