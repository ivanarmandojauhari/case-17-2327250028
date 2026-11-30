@extends('layouts.app')

@section('title', 'Tambah Pengumuman')

@section('sidebar')
    @include('partials.admin-sidebar')
@endsection

@section('content')
    <h3 class="fw-bold mb-4">Tambah Pengumuman</h3>

    <div class="card card-stats p-4">
        <form method="POST" action="{{ route('admin.announcements.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.announcements._form', ['announcement' => null])
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
            </div>
        </form>
    </div>
@endsection
