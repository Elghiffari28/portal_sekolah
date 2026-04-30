@extends('layouts.admin')
@section('title', 'Pengaturan Website')
@section('page-title', 'Pengaturan Website')

@section('content')
<div class="card shadow-sm">
    <div class="card-header" style="background:#fff;">
        <h6 class="mb-0 fw-bold"><i class="fas fa-cog me-2 text-secondary"></i>Pengaturan Umum</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.pengaturan.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">
                <div class="col-md-6">
                    <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">Informasi Sekolah</h6>
                    <div class="mb-3">
                        <label class="form-label">Nama Sekolah</label>
                        <input type="text" name="site_name" class="form-control" value="{{ setting('site_name') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tagline</label>
                        <input type="text" name="site_tagline" class="form-control" value="{{ setting('site_tagline') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" class="form-control" rows="3">{{ setting('address') }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="phone" class="form-control" value="{{ setting('phone') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">HP/Mobile</label>
                            <input type="text" name="mobile" class="form-control" value="{{ setting('mobile') }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">WhatsApp (format: 628xxx)</label>
                        <input type="text" name="whatsapp" class="form-control" value="{{ setting('whatsapp') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ setting('email') }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold text-primary border-bottom pb-2 mb-3">Konten Beranda</h6>
                    <div class="mb-3">
                        <label class="form-label">Judul Sambutan</label>
                        <input type="text" name="welcome_title" class="form-control" value="{{ setting('welcome_title') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teks Sambutan</label>
                        <textarea name="welcome_content" class="form-control" rows="5">{{ setting('welcome_content') }}</textarea>
                    </div>
                    <h6 class="fw-bold text-primary border-bottom pb-2 mb-3 mt-4">SPMB/PPDB</h6>
                    <div class="mb-3">
                        <label class="form-label">Tahun PPDB</label>
                        <input type="text" name="ppdb_year" class="form-control" value="{{ setting('ppdb_year') }}" placeholder="2026/2027">
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="ppdb_active" id="ppdb_active" value="1" {{ setting('ppdb_active') ? 'checked' : '' }}>
                            <label class="form-check-label" for="ppdb_active">Aktifkan Menu SPMB di Navbar</label>
                        </div>
                    </div>
                    <h6 class="fw-bold text-primary border-bottom pb-2 mb-3 mt-4">Media Sosial</h6>
                    <div class="mb-3">
                        <label class="form-label"><i class="fab fa-instagram text-danger me-1"></i>Instagram Username</label>
                        <input type="text" name="instagram" class="form-control" value="{{ setting('instagram') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fab fa-facebook text-primary me-1"></i>Facebook URL</label>
                        <input type="text" name="facebook" class="form-control" value="{{ setting('facebook') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fab fa-youtube text-danger me-1"></i>YouTube Channel URL</label>
                        <input type="text" name="youtube" class="form-control" value="{{ setting('youtube') }}">
                    </div>
                </div>
            </div>
            <hr>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</div>
@endsection
