@extends('layouts.admin')
@section('title', isset($gallery) ? 'Edit Foto' : 'Upload Foto')
@section('page-title', isset($gallery) ? 'Edit Foto' : 'Upload Foto')

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold">{{ isset($gallery) ? 'Edit Foto' : 'Upload Foto Baru' }}</h6></div>
            <div class="card-body">
                <form action="{{ isset($gallery) ? route('admin.galeri.update',$gallery->id) : route('admin.galeri.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($gallery)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Judul Foto <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $gallery->title ?? '') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="category" class="form-control"
                               value="{{ old('category', $gallery->category ?? '') }}" placeholder="contoh: Fasilitas, Kegiatan, Prestasi">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="description" class="form-control" rows="2">{{ old('description', $gallery->description ?? '') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Urutan Tampil</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $gallery->sort_order ?? 0) }}" style="max-width:120px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File Foto {{ !isset($gallery) ? '<span class="text-danger">*</span>' : '' }}</label>
                        @if(isset($gallery) && $gallery->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/galleries/'.$gallery->image) }}" style="height:100px;object-fit:cover;border-radius:6px;">
                        </div>
                        @endif
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                               accept="image/*" {{ !isset($gallery) ? 'required' : '' }}>
                        <small class="text-muted">Format: JPG, PNG, WebP. Maks. 3MB</small>
                        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                   {{ old('is_active', $gallery->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Tampilkan di Website</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
                        <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0">Preview</h6></div>
            <div class="card-body text-center">
                <img id="preview" src="{{ isset($gallery) && $gallery->image ? asset('storage/galleries/'.$gallery->image) : 'https://placehold.co/300x200?text=Preview+Foto' }}"
                     style="max-width:100%;max-height:220px;object-fit:cover;border-radius:8px;">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelector('input[name="image"]')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('preview').src = e.target.result;
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
