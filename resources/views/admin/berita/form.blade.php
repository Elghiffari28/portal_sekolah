@extends('layouts.admin')
@section('title', isset($news) ? 'Edit Berita' : 'Tambah Berita')
@section('page-title', isset($news) ? 'Edit Berita' : 'Tambah Berita')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header" style="background:#fff;">
                <h6 class="mb-0 fw-bold">{{ isset($news) ? 'Edit Berita' : 'Tambah Berita Baru' }}</h6>
            </div>
            <div class="card-body">
                <form action="{{ isset($news) ? route('admin.berita.update', $news->id) : route('admin.berita.store') }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($news)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Judul Berita <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $news->title ?? '') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ringkasan (Excerpt)</label>
                        <textarea name="excerpt" class="form-control" rows="2">{{ old('excerpt', $news->excerpt ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konten <span class="text-danger">*</span></label>
                        <textarea name="content" id="editor" class="form-control" rows="10">{{ old('content', $news->content ?? '') }}</textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Gambar Utama</label>
                            @if(isset($news) && $news->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/news/'.$news->image) }}" style="height:80px;object-fit:cover;border-radius:4px;">
                            </div>
                            @endif
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG, WebP. Max 2MB</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Publikasi</label>
                            <input type="date" name="published_at" class="form-control"
                                value="{{ old('published_at', isset($news) ? \Carbon\Carbon::parse($news->published_at)->format('Y-m-d') : now()->format('Y-m-d')) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1"
                                {{ old('is_published', $news->is_published ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_published">Publikasikan</label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
                        <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header" style="background:#fff;"><h6 class="mb-0">Tips Penulisan</h6></div>
            <div class="card-body" style="font-size:13px;color:#666;">
                <ul class="ps-3">
                    <li class="mb-1">Gunakan judul yang menarik dan deskriptif</li>
                    <li class="mb-1">Isi excerpt/ringkasan untuk tampilan daftar berita</li>
                    <li class="mb-1">Upload gambar dengan resolusi minimal 800x400 px</li>
                    <li class="mb-1">Konten minimal 100 kata untuk SEO yang baik</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tinymce@6/skins/ui/oxide/skin.min.css">
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
    selector: '#editor',
    plugins: 'lists link image table code',
    toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist | link image | code',
    height: 350,
    menubar: false,
});
</script>
@endpush
