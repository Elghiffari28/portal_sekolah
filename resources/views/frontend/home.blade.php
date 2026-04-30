@extends('layouts.frontend')
@section('title', 'Home - ' . setting('site_name'))

@section('content')
    <!-- Hero Slider -->
    <div class="hero-swiper swiper">
        <div class="swiper-wrapper">
            @forelse($banners as $banner)
                <div class="swiper-slide">
                    <img src="{{ asset('storage/banners/' . $banner->image) }}" alt="{{ $banner->title }}"
                        onerror="this.src='https://placehold.co/1400x500?text=Sekolah+Adiva'">
                    <div class="hero-caption">
                        <h2>{{ $banner->title ?? '' }}</h2>
                        @if ($banner->link)
                            <a href="{{ $banner->link }}" class="btn btn-sm">{{ $banner->button_text ?? 'Selengkapnya' }}</a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="swiper-slide">
                    <img src="https://placehold.co/1400x500?text=Sekolah+Adiva" alt="Banner">
                    <div class="hero-caption">
                        <h2>{{ setting('site_name') }}</h2>
                        <a href="{{ route('ppdb') }}" class="btn btn-sm">SELENGKAPNYA</a>
                    </div>
                </div>
            @endforelse
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
    </div>

    <!-- Why Choose Us -->
    @if ($pages->isNotEmpty())
        <section class="py-5">
            <div class="container">
                <div class="section-header">
                    <h2>Mengapa Memilih Kami?</h2>
                </div>
                @foreach ($pages as $page)
                    <div class="col-lg-2 col-md-4 col-6">
                        <div class="why-card card text-center h-100">

                            {{-- <img src="{{ $page->image_url ?? 'https://placehold.co/300x180' }}" alt="{{ $page->title }}"> --}}

                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="{{ route('page.show', $page->slug) }}" class="text-dark text-decoration-none">
                                        {{ $page->title }}
                                    </a>
                                </h5>

                                <p class="card-text">
                                    {{ Str::limit(strip_tags($page->content), 120) }}
                                </p>

                                <a href="{{ route('page.show', $page->slug) }}" class="btn-detail">
                                    Lihat Detail <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Welcome & Sejarah -->
    <section class="welcome-section py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <h3>{{ setting('welcome_title') }}</h3>
                    <hr style="border-color:var(--secondary);width:60px;border-width:3px;opacity:1;">
                    <p style="font-size:14px;line-height:1.8;color:#555;">{{ Str::limit(setting('welcome_content'), 300) }}
                    </p>

                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-5">
        <div class="container">
            <div class="section-header">
                <h2>Galeri Foto</h2>
            </div>
            <div class="row">
                @foreach ($galleries as $gallery)
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="gallery-item">
                            <a href="{{ asset('storage/galleries/' . $gallery->image) }}" data-fancybox="gallery"
                                data-caption="{{ $gallery->title }}">
                                <img src="{{ asset('storage/galleries/' . $gallery->image) }}" alt="{{ $gallery->title }}"
                                    onerror="this.src='https://placehold.co/300x150?text={{ urlencode($gallery->title) }}'">
                                <div class="gallery-overlay">
                                    <i class="fas fa-search-plus fa-2x mb-2"></i>
                                    {{ $gallery->title }}
                                </div>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-3">
                <a href="{{ route('galeri-foto') }}" class="btn btn-outline-primary">Lihat Semua Galeri</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="number">1200+</div>
                        <div class="label">Siswa Aktif</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="number">80+</div>
                        <div class="label">Tenaga Pengajar</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="number">200+</div>
                        <div class="label">Prestasi Siswa</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <div class="number">1945</div>
                        <div class="label">Tahun Berdiri</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 style="font-size:22px;font-weight:700;color:var(--primary-dark);">Berita Terbaru</h2>
                <a href="{{ route('berita.index') }}" class="btn btn-sm btn-outline-primary">Lihat Berita</a>
            </div>
            <div class="row g-4">
                @foreach ($latestNews as $news)
                    <div class="col-lg-4 col-md-6">
                        <div class="news-card card h-100">
                            <img src="{{ asset('storage/news/' . $news->image) }}" alt="{{ $news->title }}"
                                onerror="this.src='https://placehold.co/400x180?text=Berita'">
                            <div class="card-body">
                                <div class="news-date mb-1">
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    {{ \Carbon\Carbon::parse($news->published_at)->translatedFormat('d F Y') }}
                                </div>
                                <h5 class="card-title">
                                    <a
                                        href="{{ route('berita.show', $news->slug) }}">{{ Str::limit($news->title, 70) }}</a>
                                </h5>
                                <p class="card-text" style="font-size:13px;color:#666;">
                                    {{ Str::limit($news->excerpt, 100) }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        new Swiper('.hero-swiper', {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev'
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true
            },
        });
    </script>
@endpush
