@extends('layouts.app')

@section('title', 'Detail Pelanggan')

@section('sidebar')
    @include('partials.admin-sidebar')
@endsection

@section('content')
    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left me-1"></i>Kembali</a>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card card-stats p-4">
                <h4 class="fw-bold mb-3">{{ $user->name }}</h4>
                <dl class="row mb-0">
                    <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $user->email }}</dd>
                    <dt class="col-sm-4">Telepon</dt><dd class="col-sm-8">{{ $user->phone }}</dd>
                    <dt class="col-sm-4">Alamat</dt><dd class="col-sm-8">{{ $user->address }}</dd>
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">
                        @php $cls = ['pending'=>'bg-warning text-dark','approved'=>'bg-success','rejected'=>'bg-danger'][$user->status] ?? 'bg-secondary'; @endphp
                        <span class="badge {{ $cls }}">{{ ucfirst($user->status) }}</span>
                    </dd>
                    <dt class="col-sm-4">Terdaftar</dt><dd class="col-sm-8">{{ $user->created_at->format('d M Y H:i') }}</dd>
                    @if($user->rejection_reason)
                        <dt class="col-sm-4">Alasan Penolakan</dt>
                        <dd class="col-sm-8"><div class="alert alert-danger py-2 mb-0">{{ $user->rejection_reason }}</div></dd>
                    @endif
                </dl>
            </div>
        </div>

        <div class="col-lg-5">
            @if($user->status === 'pending')
                <div class="card card-stats p-4 mb-3">
                    <h5 class="fw-bold">Setujui Pendaftaran</h5>
                    <form method="POST" action="{{ route('admin.users.approve', $user) }}">
                        @csrf
                        <button class="btn btn-success w-100"><i class="bi bi-check-circle me-1"></i>Setujui</button>
                    </form>
                </div>

                <div class="card card-stats p-4">
                    <h5 class="fw-bold">Tolak Pendaftaran</h5>
                    <form method="POST" action="{{ route('admin.users.reject', $user) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Alasan Penolakan</label>
                            <textarea name="rejection_reason" rows="3" class="form-control @error('rejection_reason') is-invalid @enderror" required></textarea>
                        </div>
                        <button class="btn btn-danger w-100"><i class="bi bi-x-circle me-1"></i>Tolak</button>
                    </form>
                </div>
            @else
                <div class="card card-stats p-4">
                    <h5 class="fw-bold">Ubah Status</h5>
                    <p class="text-muted small">Akun sudah {{ $user->status }}. Anda dapat mengubah status di bawah ini.</p>
                    @if($user->status !== 'approved')
                        <form method="POST" action="{{ route('admin.users.approve', $user) }}" class="mb-2">
                            @csrf <button class="btn btn-success w-100"><i class="bi bi-check-circle me-1"></i>Setujui</button>
                        </form>
                    @endif
                    @if($user->status !== 'rejected')
                        <form method="POST" action="{{ route('admin.users.reject', $user) }}">
                            @csrf
                            <div class="mb-2">
                                <input type="text" name="rejection_reason" class="form-control" placeholder="Alasan penolakan" required>
                            </div>
                            <button class="btn btn-danger w-100"><i class="bi bi-x-circle me-1"></i>Tolak</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
