@extends('layouts.frontend')
@section('title', 'Kontak - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <h2>Kontak</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Kontak</li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <h5 style="font-size:16px;font-weight:700;color:#0056b3;margin-bottom:20px;">
                                    <i class="fas fa-info-circle me-2"></i>Informasi Kontak
                                </h5>
                                <ul class="list-unstyled">
                                    <li class="d-flex gap-3 mb-3">
                                        <i class="fas fa-map-marker-alt text-danger mt-1" style="width:18px;"></i>
                                        <span style="font-size:14px;">{{ setting('address') }}</span>
                                    </li>
                                    <li class="d-flex gap-3 mb-3">
                                        <i class="fas fa-phone text-primary mt-1" style="width:18px;"></i>
                                        <a href="tel:{{ setting('phone') }}" class="text-dark text-decoration-none" style="font-size:14px;">{{ setting('phone') }}</a>
                                    </li>
                                    <li class="d-flex gap-3 mb-3">
                                        <i class="fas fa-mobile-alt text-primary mt-1" style="width:18px;"></i>
                                        <a href="tel:{{ setting('mobile') }}" class="text-dark text-decoration-none" style="font-size:14px;">{{ setting('mobile') }}</a>
                                    </li>
                                    <li class="d-flex gap-3 mb-3">
                                        <i class="fab fa-whatsapp text-success mt-1" style="width:18px;"></i>
                                        <a href="https://wa.me/{{ setting('whatsapp') }}" target="_blank" class="text-dark text-decoration-none" style="font-size:14px;">{{ setting('mobile') }}</a>
                                    </li>
                                    <li class="d-flex gap-3">
                                        <i class="fas fa-envelope text-warning mt-1" style="width:18px;"></i>
                                        <a href="mailto:{{ setting('email') }}" class="text-dark text-decoration-none" style="font-size:14px;">{{ setting('email') }}</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100 overflow-hidden p-0">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.77!2d108.55!3d-6.73!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwNDMnNDguMCJTIDEwOMKwMzMnMDAuMCJF!5e0!3m2!1sid!2sid!4v1600000000000!5m2!1sid!2sid"
                                width="100%" height="250" style="border:0;display:block;" allowfullscreen loading="lazy">
                            </iframe>
                        </div>
                    </div>
                </div>

                {{-- Contact Form --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 style="font-size:16px;font-weight:700;color:#0056b3;margin-bottom:20px;">
                            <i class="fas fa-envelope me-2"></i>Kirim Pesan
                        </h5>

                        @if(session('success'))
                        <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
                        @endif

                        <form action="{{ route('kontak.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" style="font-size:13px;font-weight:600;">Nama <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name') }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" style="font-size:13px;font-weight:600;">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label" style="font-size:13px;font-weight:600;">Subjek <span class="text-danger">*</span></label>
                                    <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror"
                                        value="{{ old('subject') }}" required>
                                    @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    @php $n1 = rand(1,20); $n2 = rand(1,20); @endphp
                                    <label class="form-label" style="font-size:13px;font-weight:600;">
                                        Hasil Penjumlahan {{ $n1 }} + {{ $n2 }} = ? <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="captcha" class="form-control @error('captcha') is-invalid @enderror" required>
                                    <input type="hidden" name="captcha_answer" value="{{ $n1 + $n2 }}">
                                    @error('captcha')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label" style="font-size:13px;font-weight:600;">Isi Pesan <span class="text-danger">*</span></label>
                                    <textarea name="message" class="form-control @error('message') is-invalid @enderror"
                                        rows="5" required>{{ old('message') }}</textarea>
                                    @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane me-2"></i>Submit
                                    </button>
                                </div>
                            </div>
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
