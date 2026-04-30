@extends('layouts.admin')
@section('title', isset($video) ? 'Edit Video' : 'Tambah Video')
@section('page-title', isset($video) ? 'Edit Video' : 'Tambah Video')

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold">{{ isset($video) ? 'Edit Video' : 'Tambah Video Baru' }}</h6></div>
            <div class="card-body">
                <form action="{{ isset($video) ? route('admin.video.update',$video->id) : route('admin.video.store') }}"
                      method="POST">
                    @csrf
                    @if(isset($video)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Judul Video <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title',$video->title ?? '') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL YouTube <span class="text-danger">*</span></label>
                        <input type="url" name="youtube_url" id="youtubeUrl" class="form-control @error('youtube_url') is-invalid @enderror"
                               value="{{ old('youtube_url',$video->youtube_url ?? '') }}"
                               placeholder="https://www.youtube.com/watch?v=..." required>
                        <small class="text-muted">Masukkan link YouTube lengkap.</small>
                        @error('youtube_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3" id="previewContainer" style="{{ isset($video) && $video->youtube_id ? '' : 'display:none;' }}">
                        <label class="form-label">Preview</label>
                        <div class="ratio ratio-16x9" style="max-width:320px;">
                            <iframe id="previewFrame" src="{{ isset($video) && $video->youtube_id ? 'https://www.youtube.com/embed/'.$video->youtube_id : '' }}"
                                    frameborder="0" allowfullscreen class="rounded"></iframe>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description',$video->description ?? '') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Urutan Tampil</label>
                        <input type="number" name="sort_order" class="form-control"
                               value="{{ old('sort_order',$video->sort_order ?? 0) }}" style="max-width:120px;">
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                   {{ old('is_active',$video->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Tampilkan di Website</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
                        <a href="{{ route('admin.video.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('youtubeUrl').addEventListener('input', function() {
    const url = this.value;
    const match = url.match(/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/);
    if (match) {
        document.getElementById('previewContainer').style.display = '';
        document.getElementById('previewFrame').src = 'https://www.youtube.com/embed/' + match[1];
    }
});
</script>
@endpush
