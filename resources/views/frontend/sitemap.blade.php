@extends('layouts.frontend')
@section('title', 'Sitemap - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Sitemap</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Sitemap</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header" style="background:var(--primary);color:#fff;font-weight:700;font-size:14px;">
                                <i class="fas fa-home me-2"></i>Halaman Utama
                            </div>
                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('home') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>Home</a></li>
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('kontak') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>Kontak</a></li>
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('ppdb') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>SPMB {{ setting('ppdb_year') }}</a></li>
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('faq') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>FAQ</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header" style="background:var(--primary);color:#fff;font-weight:700;font-size:14px;">
                                <i class="fas fa-school me-2"></i>Profil Sekolah
                            </div>
                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('sejarah') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>Sejarah Berdiri</a></li>
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('visi-misi') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>Visi dan Misi</a></li>
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('jam-operasional') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>Jam Operasional</a></li>
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('prestasi') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>Prestasi</a></li>
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('fasilitas') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>Fasilitas</a></li>
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('ekstra-kurikuler') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>Ekstra Kurikuler</a></li>
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('tenaga-pengajar') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>Tenaga Pengajar</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header" style="background:var(--primary);color:#fff;font-weight:700;font-size:14px;">
                                <i class="fas fa-newspaper me-2"></i>Informasi
                            </div>
                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('berita.index') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>Berita</a></li>
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('agenda.index') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>Agenda</a></li>
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('download.index') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>Download</a></li>
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('galeri-foto') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>Galeri Foto</a></li>
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('galeri-video') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>Galeri Video</a></li>
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('alumni') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>Alumni</a></li>
                                    <li class="list-group-item" style="font-size:13px;"><a href="{{ route('testimonial') }}" class="text-dark text-decoration-none"><i class="fas fa-chevron-right me-2 text-primary" style="font-size:10px;"></i>Testimonial</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                @if($news->count())
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header" style="background:var(--secondary);color:#fff;font-weight:700;font-size:14px;">
                        <i class="fas fa-list me-2"></i>Daftar Berita Terbaru
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @foreach($news as $item)
                            <li class="list-group-item" style="font-size:13px;">
                                <a href="{{ route('berita.show', $item->slug) }}" class="text-dark text-decoration-none">
                                    <i class="fas fa-chevron-right me-2 text-danger" style="font-size:10px;"></i>{{ $item->title }}
                                    <span class="text-muted ms-2" style="font-size:11px;">({{ \Carbon\Carbon::parse($item->published_at)->format('d/m/Y') }})</span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif
            </div>
            <div class="col-lg-4">@include('frontend.partials.sidebar')</div>
        </div>
    </div>
</section>
@endsection
