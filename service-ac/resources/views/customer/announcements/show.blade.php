@extends('layouts.app')

@section('title', $announcement->title)

@section('sidebar')
    @include('partials.customer-sidebar')
@endsection

@section('content')
    <a href="{{ route('customer.announcements.index') }}" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left me-1"></i>Kembali</a>

    <div class="card card-stats p-4">
        <h2 class="fw-bold">{{ $announcement->title }}</h2>
        <small class="text-muted mb-3"><i class="bi bi-calendar me-1"></i>{{ $announcement->created_at->format('d M Y H:i') }} &middot; oleh {{ $announcement->author?->name ?? 'Admin' }}</small>

        @if($announcement->image)
            <img src="{{ asset('storage/'.$announcement->image) }}" class="img-fluid rounded mb-4" alt="{{ $announcement->title }}">
        @endif

        <div class="fs-5 text-dark mb-4" style="white-space: pre-line;">{{ $announcement->content }}</div>

        @if($announcement->video_url)
            <h5 class="fw-bold mt-4">Video Pendukung</h5>
            <div class="ratio ratio-16x9 rounded overflow-hidden">
                <iframe src="{{ $announcement->video_url }}" allowfullscreen></iframe>
            </div>
        @endif
    </div>
@endsection
