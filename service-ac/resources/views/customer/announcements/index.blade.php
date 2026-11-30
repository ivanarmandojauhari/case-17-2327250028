@extends('layouts.app')

@section('title', 'Pengumuman')

@section('sidebar')
    @include('partials.customer-sidebar')
@endsection

@section('content')
    <h3 class="fw-bold mb-4"><i class="bi bi-megaphone me-2"></i>Pengumuman</h3>

    @forelse($announcements as $announcement)
        <a href="{{ route('customer.announcements.show', $announcement) }}" class="text-decoration-none text-dark">
            <div class="card card-stats mb-3">
                <div class="row g-0">
                    @if($announcement->image)
                        <div class="col-md-3">
                            <img src="{{ asset('storage/'.$announcement->image) }}" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="{{ $announcement->title }}">
                        </div>
                        <div class="col-md-9">
                    @else
                        <div class="col-md-12">
                    @endif
                            <div class="card-body">
                                <h5 class="card-title fw-bold">{{ $announcement->title }}</h5>
                                <p class="card-text text-muted">{{ \Illuminate\Support\Str::limit($announcement->content, 200) }}</p>
                                <small class="text-muted"><i class="bi bi-calendar me-1"></i>{{ $announcement->created_at->format('d M Y H:i') }} &middot; oleh {{ $announcement->author?->name ?? 'Admin' }}</small>
                            </div>
                        </div>
                </div>
            </div>
        </a>
    @empty
        <div class="card card-stats p-5 text-center text-muted">
            <i class="bi bi-inbox display-6"></i>
            <p class="mb-0 mt-2">Belum ada pengumuman.</p>
        </div>
    @endforelse

    <div class="mt-3">{{ $announcements->links() }}</div>
@endsection
