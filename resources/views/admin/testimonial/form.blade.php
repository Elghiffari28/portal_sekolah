@extends('layouts.admin')
@section('title', isset($testimonial) ? 'Edit Testimonial' : 'Tambah Testimonial')
@section('page-title', isset($testimonial) ? 'Edit Testimonial' : 'Tambah Testimonial')

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold">{{ isset($testimonial) ? 'Edit Testimonial' : 'Tambah Testimonial Baru' }}</h6></div>
            <div class="card-body">
                <form action="{{ isset($testimonial) ? route('admin.testimonial.update',$testimonial->id) : route('admin.testimonial.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($testimonial)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name',$testimonial->name ?? '') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jabatan / Keterangan</label>
                        <input type="text" name="title" class="form-control"
                               value="{{ old('title',$testimonial->title ?? '') }}" placeholder="contoh: Orang Tua Siswa, Alumni 2015">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Isi Testimonial <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="4" required>{{ old('content',$testimonial->content ?? '') }}</textarea>
                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Rating</label>
                            <select name="rating" class="form-select">
                                @for($i=5;$i>=1;$i--)
                                <option value="{{ $i }}" {{ old('rating',$testimonial->rating ?? 5) == $i ? 'selected' : '' }}>
                                    {{ $i }} Bintang {{ $i==5 ? '⭐⭐⭐⭐⭐' : ($i==4 ? '⭐⭐⭐⭐' : ($i==3 ? '⭐⭐⭐' : ($i==2 ? '⭐⭐' : '⭐'))) }}
                                </option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Urutan Tampil</label>
                            <input type="number" name="sort_order" class="form-control"
                                   value="{{ old('sort_order',$testimonial->sort_order ?? 0) }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto</label>
                        @if(isset($testimonial) && $testimonial->photo)
                        <div class="mb-2">
                            <img src="{{ asset('storage/testimonials/'.$testimonial->photo) }}"
                                 style="width:60px;height:60px;object-fit:cover;border-radius:50%;border:2px solid #dee2e6;">
                        </div>
                        @endif
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <small class="text-muted">Foto profil. Maks 2MB.</small>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                   {{ old('is_active',$testimonial->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Tampilkan di Website</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
                        <a href="{{ route('admin.testimonial.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
