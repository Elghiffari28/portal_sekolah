@extends('layouts.admin')
@section('title', isset($achievement) ? 'Edit Prestasi' : 'Tambah Prestasi')
@section('page-title', isset($achievement) ? 'Edit Prestasi' : 'Tambah Prestasi')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold">{{ isset($achievement) ? 'Edit Prestasi' : 'Tambah Prestasi Baru' }}</h6></div>
            <div class="card-body">
                <form action="{{ isset($achievement) ? route('admin.prestasi.update',$achievement->id) : route('admin.prestasi.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($achievement)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Nama Prestasi / Penghargaan <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title',$achievement->title ?? '') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Siswa</label>
                            <input type="text" name="student_name" class="form-control" value="{{ old('student_name',$achievement->student_name ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kelas</label>
                            <input type="text" name="class" class="form-control" value="{{ old('class',$achievement->class ?? '') }}" placeholder="contoh: VI A">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="">-- Pilih --</option>
                                @foreach(['Akademik','Olahraga','Seni','Sains','Agama','Lainnya'] as $cat)
                                <option value="{{ $cat }}" {{ old('category',$achievement->category ?? '') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tingkat <span class="text-danger">*</span></label>
                            <select name="level" class="form-select @error('level') is-invalid @enderror" required>
                                <option value="">-- Pilih --</option>
                                @foreach(['Sekolah','Kecamatan','Kota','Provinsi','Nasional','Internasional'] as $lvl)
                                <option value="{{ $lvl }}" {{ old('level',$achievement->level ?? '') == $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                                @endforeach
                            </select>
                            @error('level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tahun <span class="text-danger">*</span></label>
                            <input type="number" name="year" class="form-control @error('year') is-invalid @enderror"
                                   value="{{ old('year',$achievement->year ?? date('Y')) }}" min="2000" max="{{ date('Y')+1 }}" required>
                            @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description',$achievement->description ?? '') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto/Sertifikat</label>
                        @if(isset($achievement) && $achievement->image)
                        <div class="mb-2"><img src="{{ asset('storage/achievements/'.$achievement->image) }}" style="height:80px;object-fit:cover;border-radius:6px;"></div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Maks 2MB</small>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                   {{ old('is_active',$achievement->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Tampilkan di Website</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
                        <a href="{{ route('admin.prestasi.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
