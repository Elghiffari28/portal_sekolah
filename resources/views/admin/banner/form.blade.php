@extends('layouts.admin')
@section('title', isset($banner) ? 'Edit Banner' : 'Tambah Banner')
@section('page-title', isset($banner) ? 'Edit Banner' : 'Tambah Banner')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold">{{ isset($banner) ? 'Edit Banner' : 'Tambah Banner Baru' }}</h6></div>
            <div class="card-body">
                <form action="{{ isset($banner) ? route('admin.banner.update',$banner->id) : route('admin.banner.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($banner)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Judul Banner <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title',$banner->title ?? '') }}" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-7">
                            <label class="form-label">Link URL</label>
                            <input type="text" name="link" class="form-control" value="{{ old('link',$banner->link ?? '') }}" placeholder="/ppdb atau https://...">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Teks Tombol</label>
                            <input type="text" name="button_text" class="form-control" value="{{ old('button_text',$banner->button_text ?? 'SELENGKAPNYA') }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Urutan Tampil</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order',$banner->sort_order ?? 0) }}" style="max-width:120px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar Banner {{ !isset($banner) ? '<span class="text-danger">*</span>' : '' }}</label>
                        @if(isset($banner) && $banner->image)
                        <div class="mb-2"><img src="{{ asset('storage/banners/'.$banner->image) }}" style="height:80px;object-fit:cover;border-radius:6px;"></div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/*" {{ !isset($banner) ? 'required' : '' }}>
                        <small class="text-muted">Ukuran ideal: 1400x500 px. Maks 3MB.</small>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                   {{ old('is_active',$banner->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Aktifkan Banner</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
                        <a href="{{ route('admin.banner.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
