@extends('layouts.admin')
@section('title', isset($alumni) ? 'Edit Alumni' : 'Tambah Alumni')
@section('page-title', isset($alumni) ? 'Edit Alumni' : 'Tambah Alumni')

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold">{{ isset($alumni) ? 'Edit Data Alumni' : 'Tambah Alumni Baru' }}</h6></div>
            <div class="card-body">
                <form action="{{ isset($alumni) ? route('admin.alumni.update',$alumni->id) : route('admin.alumni.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($alumni)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name',$alumni->name ?? '') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun Lulus <span class="text-danger">*</span></label>
                        <input type="number" name="graduation_year" class="form-control @error('graduation_year') is-invalid @enderror"
                               value="{{ old('graduation_year',$alumni->graduation_year ?? date('Y')) }}"
                               min="1990" max="{{ date('Y') }}" style="max-width:150px;" required>
                        @error('graduation_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sekolah Lanjutan</label>
                        <input type="text" name="current_school" class="form-control"
                               value="{{ old('current_school',$alumni->current_school ?? '') }}" placeholder="SMP/SMA yang dituju">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kisah / Cerita Singkat</label>
                        <textarea name="story" class="form-control" rows="4">{{ old('story',$alumni->story ?? '') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto</label>
                        @if(isset($alumni) && $alumni->photo)
                        <div class="mb-2">
                            <img src="{{ asset('storage/alumni/'.$alumni->photo) }}"
                                 style="width:70px;height:70px;object-fit:cover;border-radius:50%;border:3px solid #dee2e6;">
                        </div>
                        @endif
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <small class="text-muted">Maks 2MB.</small>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                   {{ old('is_active',$alumni->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Tampilkan di Website</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
                        <a href="{{ route('admin.alumni.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
