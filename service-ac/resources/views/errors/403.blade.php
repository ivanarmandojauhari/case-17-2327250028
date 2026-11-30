@extends('layouts.app')

@section('title', '403 - Akses Ditolak')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-stats text-center p-5">
                <div class="display-1 text-danger"><i class="bi bi-shield-exclamation"></i></div>
                <h2 class="fw-bold mt-3">403 - Akses Ditolak</h2>
                <p class="text-muted">{{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman ini.' }}</p>
                <a href="{{ url('/') }}" class="btn btn-primary mt-3"><i class="bi bi-house me-1"></i>Kembali ke Beranda</a>
            </div>
        </div>
    </div>
@endsection
