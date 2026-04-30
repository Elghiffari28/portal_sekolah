@extends('layouts.frontend')
@section('title', 'SPMB ' . setting('ppdb_year') . ' - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <h2>SPMB {{ setting('ppdb_year') }}</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">SPMB {{ setting('ppdb_year') }}</li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                @if($page)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h3 style="font-size:20px;font-weight:700;color:#0056b3;margin-bottom:15px;">
                            {{ $page->title }}
                        </h3>
                        <div style="font-size:14px;line-height:1.9;color:#444;">{!! $page->content !!}</div>
                    </div>
                </div>
                @endif

                {{-- Registration Form --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header" style="background:linear-gradient(135deg,#0056b3,#003d80);color:#fff;border-radius:8px 8px 0 0;">
                        <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Formulir Pendaftaran Online</h5>
                    </div>
                    <div class="card-body p-4">
                        @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        @endif

                        <form action="{{ route('ppdb.store') }}" method="POST">
                            @csrf
                            <h6 class="fw-bold text-primary mb-3 border-bottom pb-2">Data Calon Siswa</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-md-12">
                                    <label class="form-label" style="font-size:13px;font-weight:600;">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="student_name" class="form-control @error('student_name') is-invalid @enderror"
                                        value="{{ old('student_name') }}" required>
                                    @error('student_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" style="font-size:13px;font-weight:600;">Tempat Lahir <span class="text-danger">*</span></label>
                                    <input type="text" name="birth_place" class="form-control @error('birth_place') is-invalid @enderror"
                                        value="{{ old('birth_place') }}" required>
                                    @error('birth_place')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" style="font-size:13px;font-weight:600;">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" name="birth_date" class="form-control @error('birth_date') is-invalid @enderror"
                                        value="{{ old('birth_date') }}" required>
                                    @error('birth_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" style="font-size:13px;font-weight:600;">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                                        <option value="">-- Pilih --</option>
                                        <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" style="font-size:13px;font-weight:600;">Asal Sekolah (TK)</label>
                                    <input type="text" name="previous_school" class="form-control"
                                        value="{{ old('previous_school') }}">
                                </div>
                            </div>

                            <h6 class="fw-bold text-primary mb-3 border-bottom pb-2">Data Orang Tua</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label" style="font-size:13px;font-weight:600;">Nama Ayah <span class="text-danger">*</span></label>
                                    <input type="text" name="father_name" class="form-control @error('father_name') is-invalid @enderror"
                                        value="{{ old('father_name') }}" required>
                                    @error('father_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" style="font-size:13px;font-weight:600;">Nama Ibu <span class="text-danger">*</span></label>
                                    <input type="text" name="mother_name" class="form-control @error('mother_name') is-invalid @enderror"
                                        value="{{ old('mother_name') }}" required>
                                    @error('mother_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" style="font-size:13px;font-weight:600;">No. HP / WhatsApp <span class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                        value="{{ old('phone') }}" required>
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" style="font-size:13px;font-weight:600;">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label" style="font-size:13px;font-weight:600;">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea name="address" class="form-control @error('address') is-invalid @enderror"
                                        rows="3" required>{{ old('address') }}</textarea>
                                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Pendaftaran
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                @include('frontend.partials.sidebar')
            </div>
        </div>
    </div>
</section>
@endsection
