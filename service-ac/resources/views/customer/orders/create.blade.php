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
                <div class="col-md-6">
                    <label class="form-label">Jenis Layanan</label>
                    <select name="service_type" class="form-select @error('service_type') is-invalid @enderror" required>
                        <option value="">-- Pilih layanan --</option>
                        <option value="cuci_ac" {{ old('service_type') == 'cuci_ac' ? 'selected' : '' }}>Cuci AC</option>
                        <option value="isi_freon" {{ old('service_type') == 'isi_freon' ? 'selected' : '' }}>Isi Freon</option>
                        <option value="bongkar_pasang" {{ old('service_type') == 'bongkar_pasang' ? 'selected' : '' }}>Bongkar Pasang</option>
                        <option value="perbaikan_umum" {{ old('service_type') == 'perbaikan_umum' ? 'selected' : '' }}>Perbaikan Umum</option>
                        <option value="maintenance_rutin" {{ old('service_type') == 'maintenance_rutin' ? 'selected' : '' }}>Maintenance Rutin</option>
                    </select>
                </div>
                <div class="col-md-4">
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
