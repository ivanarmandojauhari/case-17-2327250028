@extends('layouts.app')

@section('title', '404 - Tidak Ditemukan')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-stats text-center p-5">
                <div class="display-1 text-warning"><i class="bi bi-exclamation-triangle"></i></div>
                <h2 class="fw-bold mt-3">404 - Halaman Tidak Ditemukan</h2>
                <p class="text-muted">Halaman yang Anda cari tidak ditemukan atau sudah dipindahkan.</p>
                <a href="{{ url('/') }}" class="btn btn-primary mt-3"><i class="bi bi-house me-1"></i>Kembali ke Beranda</a>
            </div>
        </div>
    </div>
@endsection
