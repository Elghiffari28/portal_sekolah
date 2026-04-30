@extends('layouts.admin')
@section('title', isset($teacher) ? 'Edit Guru' : 'Tambah Guru')
@section('page-title', isset($teacher) ? 'Edit Guru' : 'Tambah Guru')

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold">{{ isset($teacher) ? 'Edit Data Guru' : 'Tambah Guru Baru' }}</h6></div>
            <div class="card-body">
                <form action="{{ isset($teacher) ? route('admin.guru.update',$teacher->id) : route('admin.guru.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($teacher)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name',$teacher->name ?? '') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jabatan/Posisi <span class="text-danger">*</span></label>
                        <input type="text" name="position" class="form-control @error('position') is-invalid @enderror"
                               value="{{ old('position',$teacher->position ?? '') }}" placeholder="contoh: Wali Kelas III A, Guru Agama" required>
                        @error('position')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pendidikan Terakhir</label>
                        <input type="text" name="education" class="form-control"
                               value="{{ old('education',$teacher->education ?? '') }}" placeholder="contoh: S1 PGSD Universitas...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi / Bio Singkat</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description',$teacher->description ?? '') }}</textarea>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Urutan Tampil</label>
                            <input type="number" name="sort_order" class="form-control"
                                   value="{{ old('sort_order',$teacher->sort_order ?? 0) }}" style="max-width:120px;">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto</label>
                        @if(isset($teacher) && $teacher->photo)
                        <div class="mb-2">
                            <img src="{{ asset('storage/teachers/'.$teacher->photo) }}"
                                 style="width:80px;height:80px;object-fit:cover;border-radius:50%;border:3px solid #dee2e6;">
                        </div>
                        @endif
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <small class="text-muted">Foto wajah, min 200x200 px. Maks 2MB.</small>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                   {{ old('is_active',$teacher->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Tampilkan di Website</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
                        <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
