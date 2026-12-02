@extends('layouts.app')

@section('title', 'Buat Pesanan Service')

@section('sidebar')
    @include('partials.customer-sidebar')
@endsection

@section('content')
    <h3 class="fw-bold mb-4"><i class="bi bi-plus-circle me-2"></i>Pesanan Service Baru</h3>

    <div class="card card-stats p-4">
        <form method="POST" action="{{ route('customer.orders.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Jenis Layanan</label>
                    <select name="service_type" class="form-select @error('service_type') is-invalid @enderror" required>
                        <option value="">-- Pilih layanan --</option>
                        @foreach(\App\Models\Order::SERVICE_TYPES as $value => $label)
                            <option value="{{ $value }}" {{ old('service_type') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tipe AC</label>
                    <select name="tipe_ac" class="form-select @error('tipe_ac') is-invalid @enderror" required>
                        <option value="">-- Pilih tipe AC --</option>
                        @foreach(\App\Models\Order::AC_TYPES as $value => $label)
                            <option value="{{ $value }}" {{ old('tipe_ac') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Merek AC</label>
                    <input type="text" name="ac_brand" value="{{ old('ac_brand') }}" class="form-control @error('ac_brand') is-invalid @enderror" placeholder="Daikin, Panasonic, dll.">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Jumlah Unit</label>
                    <input type="number" name="ac_unit_count" value="{{ old('ac_unit_count', 1) }}" class="form-control @error('ac_unit_count') is-invalid @enderror" min="1" max="50" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi Masalah / Permintaan</label>
                    <textarea name="problem_description" rows="3" class="form-control @error('problem_description') is-invalid @enderror" required>{{ old('problem_description') }}</textarea>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Alamat Service</label>
                    <textarea name="service_address" rows="2" class="form-control @error('service_address') is-invalid @enderror" required>{{ old('service_address', auth()->user()->address) }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jadwal Diinginkan</label>
                    <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}" class="form-control @error('scheduled_at') is-invalid @enderror" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Foto Kondisi AC (opsional)</label>
                    <input type="file" name="ac_photo" accept="image/*" class="form-control @error('ac_photo') is-invalid @enderror">
                    <div class="form-text">JPG/PNG/WEBP, maksimal 2 MB.</div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('customer.orders.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i>Kirim Pesanan</button>
            </div>
        </form>
    </div>
@endsection
