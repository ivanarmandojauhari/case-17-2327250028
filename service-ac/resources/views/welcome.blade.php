@extends('layouts.app')

@section('title', 'ServiceAC - The Ultimate AC Care Club')

@section('content')
    <section class="hero p-4 p-md-5 mb-5">
        <i class="bi bi-snow2 hero-decoration"></i>

        <div class="row align-items-center g-4 position-relative">
            <div class="col-lg-7">
                <span class="hero-badge">
                    <span style="width:8px;height:8px;background:var(--gold);border-radius:50%;"></span>
                    Teknisi Tersertifikasi Palembang
                </span>

                <h1 class="hero-title mt-4">
                    THE ULTIMATE<br>
                    <em>AC Care Club</em>
                </h1>

                <p class="mt-3 mb-4" style="color: var(--text-muted); max-width: 520px; font-size: 1.05rem;">
                    Savor the Comfort, Join the Club. Pesan jasa cuci AC, isi freon, bongkar-pasang, dan perbaikan AC langsung dari aplikasi &mdash; cepat, transparan, bergaransi.
                </p>

                <div class="d-flex gap-2 flex-wrap mb-4">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-speedometer2 me-2"></i> Masuk Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-person-plus me-2"></i> Gabung Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
                        </a>
                    @endauth
                </div>

                <div class="d-flex align-items-center gap-3 mt-4">
                    <div class="thumb-chip"><i class="bi bi-droplet"></i></div>
                    <div class="thumb-chip"><i class="bi bi-wind"></i></div>
                    <div class="thumb-chip"><i class="bi bi-tools"></i></div>
                    <div class="thumb-chip"><i class="bi bi-gear"></i></div>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <span style="width:6px;height:6px;background:var(--cream);border-radius:50%;opacity:1;"></span>
                    <span style="width:6px;height:6px;background:var(--cream);border-radius:50%;opacity:0.4;"></span>
                    <span style="width:6px;height:6px;background:var(--cream);border-radius:50%;opacity:0.4;"></span>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="media-frame">
                    <i class="bi bi-snow2"></i>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="text-center mb-4">
            <span class="brand-mark" style="font-size: 0.75rem;">Menu Layanan</span>
            <h2 class="hero-title mt-2" style="font-size: clamp(2rem, 4vw, 3rem);"><em>Pilihan Service AC</em></h2>
        </div>

        <div class="row g-4">
            @php
                $services = [
                    ['icon' => 'bi-droplet-half', 'name' => 'Cuci AC', 'desc' => 'Pembersihan menyeluruh indoor + outdoor unit.'],
                    ['icon' => 'bi-snow',          'name' => 'Isi Freon', 'desc' => 'Pengisian freon R32 / R410A sesuai standar.'],
                    ['icon' => 'bi-tools',         'name' => 'Bongkar Pasang', 'desc' => 'Pindah lokasi / pasang unit baru.'],
                    ['icon' => 'bi-gear-wide-connected', 'name' => 'Perbaikan', 'desc' => 'Diagnosa & perbaikan AC bermasalah.'],
                ];
            @endphp
            @foreach($services as $s)
                <div class="col-sm-6 col-lg-3">
                    <div class="card p-4 text-center h-100">
                        <div class="mb-3" style="font-size: 2.6rem; color: var(--cream);">
                            <i class="bi {{ $s['icon'] }}"></i>
                        </div>
                        <h5 class="fw-bold mb-2">{{ $s['name'] }}</h5>
                        <p class="text-muted small mb-0">{{ $s['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mb-5">
        <div class="card p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-md-6">
                    <span class="brand-mark" style="font-size: 0.75rem;">Cara Kerja</span>
                    <h3 class="hero-title mt-2" style="font-size: clamp(1.6rem, 3vw, 2.3rem);"><em>5 Langkah Mudah</em></h3>
                    <ol class="mt-3 mb-0" style="color: var(--text); padding-left: 1.2rem;">
                        <li class="mb-2">Daftar akun dan tunggu verifikasi admin.</li>
                        <li class="mb-2">Buat pesanan jasa service sesuai kebutuhan.</li>
                        <li class="mb-2">Admin verifikasi dan memberikan estimasi biaya.</li>
                        <li class="mb-2">Konfirmasi pembayaran melalui aplikasi.</li>
                        <li class="mb-0">Teknisi datang &amp; mengerjakan di lokasi Anda.</li>
                    </ol>
                </div>
                <div class="col-md-6">
                    <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow" style="border: 1px solid var(--border);">
                        <iframe src="https://www.youtube.com/embed/BRjIISyRA_M" title="Panduan Service AC" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-4">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <div style="font-size:2rem;color:var(--gold);"><i class="bi bi-patch-check-fill"></i></div>
                    <h5 class="fw-bold mt-2">Teknisi Tersertifikasi</h5>
                    <p class="text-muted small mb-0">Pengalaman 5+ tahun menangani AC split, cassette, dan standing floor.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <div style="font-size:2rem;color:var(--gold);"><i class="bi bi-clock-history"></i></div>
                    <h5 class="fw-bold mt-2">Pemesanan 24/7</h5>
                    <p class="text-muted small mb-0">Order kapan pun dari aplikasi; admin merespons di jam kerja.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <div style="font-size:2rem;color:var(--gold);"><i class="bi bi-shield-check"></i></div>
                    <h5 class="fw-bold mt-2">Garansi 14 Hari</h5>
                    <p class="text-muted small mb-0">Berlaku untuk semua layanan service dan perbaikan.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
