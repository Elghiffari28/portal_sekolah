@extends('layouts.admin')
@section('title', isset($download) ? 'Edit File' : 'Upload File')
@section('page-title', isset($download) ? 'Edit File' : 'Upload File')

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold">{{ isset($download) ? 'Edit File Download' : 'Upload File Baru' }}</h6></div>
            <div class="card-body">
                <form action="{{ isset($download) ? route('admin.download.update',$download->id) : route('admin.download.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($download)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Judul File <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title',$download->title ?? '') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="category" class="form-control"
                               value="{{ old('category',$download->category ?? '') }}" placeholder="contoh: Formulir, Jadwal, Pengumuman">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="2">{{ old('description',$download->description ?? '') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File {{ !isset($download) ? '<span class="text-danger">*</span>' : '' }}</label>
                        @if(isset($download) && $download->file)
                        <div class="mb-2 p-2 bg-light rounded">
                            <i class="fas fa-file me-2 text-primary"></i>
                            <span style="font-size:13px;">{{ $download->file }}</span>
                        </div>
                        @endif
                        <input type="file" name="file" class="form-control @error('file') is-invalid @enderror"
                               {{ !isset($download) ? 'required' : '' }}>
                        <small class="text-muted">PDF, DOC, DOCX, XLS, XLSX, ZIP. Maks 10MB.</small>
                        @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                   {{ old('is_active',$download->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Aktifkan untuk Download</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
                        <a href="{{ route('admin.download.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
