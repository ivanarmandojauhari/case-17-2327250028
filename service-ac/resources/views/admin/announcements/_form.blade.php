<div class="row g-3">
    <div class="col-12">
        <label class="form-label">Judul</label>
        <input type="text" name="title" value="{{ old('title', $announcement?->title) }}" class="form-control @error('title') is-invalid @enderror" required>
    </div>
    <div class="col-12">
        <label class="form-label">Isi Pengumuman</label>
        <textarea name="content" rows="6" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $announcement?->content) }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Gambar (opsional)</label>
        <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
        @if($announcement?->image)
            <div class="mt-2">
                <img src="{{ asset('storage/'.$announcement->image) }}" class="img-thumbnail" style="max-height: 120px;" alt="Pratinjau">
            </div>
        @endif
    </div>
    <div class="col-md-6">
        <label class="form-label">URL Video Embed (opsional)</label>
        <input type="url" name="video_url" value="{{ old('video_url', $announcement?->video_url) }}" class="form-control @error('video_url') is-invalid @enderror" placeholder="https://www.youtube.com/embed/...">
        <div class="form-text">Contoh: https://www.youtube.com/embed/VIDEO_ID</div>
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input type="hidden" name="is_published" value="0">
            <input class="form-check-input" type="checkbox" name="is_published" value="1" id="pubSwitch" {{ old('is_published', $announcement?->is_published ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="pubSwitch">Terbitkan pengumuman</label>
        </div>
    </div>
</div>
