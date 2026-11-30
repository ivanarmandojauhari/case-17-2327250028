@extends('layouts.app')

@section('title', 'Status Pendaftaran')

@section('content')
    @php $user = auth()->user(); @endphp
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0 rounded-4 text-center">
                <div class="card-body p-4 p-md-5">
                    @if($user->status === 'pending')
                        <div class="display-1 text-warning"><i class="bi bi-hourglass-split"></i></div>
                        <h3 class="fw-bold mt-3">Menunggu Verifikasi</h3>
                        <p class="text-muted">Pendaftaran akun Anda sedang ditinjau oleh admin. Mohon tunggu hingga akun Anda diverifikasi.</p>
                    @elseif($user->status === 'approved')
                        <div class="display-1 text-success"><i class="bi bi-check-circle"></i></div>
                        <h3 class="fw-bold mt-3">Akun Anda Aktif</h3>
                        <p class="text-muted">Akun Anda telah diverifikasi. Anda dapat mulai memesan jasa service.</p>
                        <a href="{{ route('customer.dashboard') }}" class="btn btn-primary">
                            <i class="bi bi-speedometer2 me-1"></i> Masuk Dashboard
                        </a>
                    @else
                        <div class="display-1 text-danger"><i class="bi bi-x-circle"></i></div>
                        <h3 class="fw-bold mt-3">Pendaftaran Ditolak</h3>
                        <p class="text-muted mb-1">Alasan penolakan:</p>
                        <div class="alert alert-danger mt-2">{{ $user->rejection_reason ?? 'Tidak ada alasan yang dicantumkan.' }}</div>
                    @endif

                    <hr>
                    <div class="text-start small">
                        <strong>Data Anda:</strong>
                        <ul class="list-unstyled mt-2 mb-0">
                            <li><i class="bi bi-person me-2"></i>{{ $user->name }}</li>
                            <li><i class="bi bi-envelope me-2"></i>{{ $user->email }}</li>
                            <li><i class="bi bi-telephone me-2"></i>{{ $user->phone }}</li>
                            <li><i class="bi bi-geo-alt me-2"></i>{{ $user->address }}</li>
                        </ul>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
