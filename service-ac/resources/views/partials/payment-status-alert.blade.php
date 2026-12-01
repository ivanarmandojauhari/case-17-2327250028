@php
    [$alertType, $alertIcon, $alertMessage] = match ($payment->status) {
        'pending' => [
            'warning',
            'hourglass-split',
            $audience === 'admin'
                ? 'Konfirmasi pembayaran ini menunggu verifikasi Anda.'
                : 'Konfirmasi pembayaran telah dikirim dan menunggu verifikasi admin.',
        ],
        'approved' => ['success', 'check-circle-fill', 'Pembayaran telah disetujui admin.'],
        'rejected' => ['danger', 'x-circle-fill', 'Pembayaran ditolak. Silakan periksa catatan admin dan kirim ulang konfirmasi.'],
        default => ['info', 'info-circle-fill', 'Status pembayaran: '.ucfirst(str_replace('_', ' ', $payment->status)).'.'],
    };
@endphp

<div class="alert alert-{{ $alertType }} d-flex align-items-start gap-2" role="status">
    <i class="bi bi-{{ $alertIcon }} mt-1"></i>
    <div>
        <div>{{ $alertMessage }}</div>
        @if($payment->status === 'rejected' && $payment->admin_note)
            <div class="small mt-1"><strong>Catatan admin:</strong> {{ $payment->admin_note }}</div>
        @endif
        @isset($retryUrl)
            @if($payment->status === 'rejected')
                <a href="{{ $retryUrl }}" class="btn btn-sm btn-warning mt-2">
                    <i class="bi bi-arrow-repeat me-1"></i>Kirim Ulang Konfirmasi
                </a>
            @endif
        @endisset
    </div>
</div>
