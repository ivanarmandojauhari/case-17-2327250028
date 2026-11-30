@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card p-4 p-md-5">
                <div class="text-center mb-4">
                    <i class="bi bi-snow2" style="font-size: 2.6rem; color: var(--cream);"></i>
                    <span class="brand-mark mt-3 d-block" style="font-size: 0.7rem;">Welcome back</span>
                    <h3 class="hero-title mt-1" style="font-size: 1.9rem;"><em>Masuk ke Club</em></h3>
                    <p class="text-muted small mb-0">Gunakan akun terdaftar untuk melanjutkan.</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label for="remember" class="form-check-label">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </button>

                    <p class="text-center mt-3 mb-0 small">
                        Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold">Daftar di sini</a>
                    </p>
                </form>

                <hr class="my-4">
                <div class="small text-muted">
                    <strong style="color: var(--cream);">Akun demo:</strong><br>
                    Admin: <code>admin@serviceac.test</code> / <code>password</code><br>
                    Pelanggan: <code>customer@serviceac.test</code> / <code>password</code>
                </div>
            </div>
        </div>
    </div>
@endsection
