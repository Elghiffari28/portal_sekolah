@extends('layouts.admin')
@section('title', isset($page) ? 'Edit Halaman' : 'Tambah Halaman')
@section('page-title', isset($page) ? 'Edit Halaman' : 'Tambah Halaman')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">{{ isset($page) ? 'Edit Halaman: '.$page->title : 'Tambah Halaman Baru' }}</h6></div>
    <div class="card-body">
        <form action="{{ isset($page) ? route('admin.halaman.update',$page->id) : route('admin.halaman.store') }}" method="POST">
            @csrf
            @if(isset($page)) @method('PUT') @endif

            <div class="row mb-3">
                <div class="col-md-8">
                    <label class="form-label">Judul Halaman <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title',$page->title ?? '') }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Urutan</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order',$page->sort_order ?? 0) }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Meta Description</label>
                <input type="text" name="meta_description" class="form-control" maxlength="160"
                       value="{{ old('meta_description',$page->meta_description ?? '') }}" placeholder="Deskripsi singkat untuk mesin pencari (max 160 karakter)">
            </div>
            <div class="mb-3">
                <label class="form-label">Konten Halaman <span class="text-danger">*</span></label>
                <textarea name="content" id="editor" class="form-control @error('content') is-invalid @enderror" rows="15">{{ old('content',$page->content ?? '') }}</textarea>
                @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                           {{ old('is_active', $page->is_active ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Aktifkan Halaman</label>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
                <a href="{{ route('admin.halaman.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
    selector: '#editor',
    plugins: 'lists link image table code',
    toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist | table link image | code',
    height: 450,
    menubar: false,
});
</script>
@endpush
