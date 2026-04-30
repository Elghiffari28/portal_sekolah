<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $metaDescription ?? setting('site_tagline') }}">
    <title>@yield('title', setting('site_name'))</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/logo/logo.png') }}" type="image/png">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&family=Roboto:wght@300;400;500;700&display=swap"
        rel="stylesheet">
    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <!-- Fancybox -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css">

    <style>
        :root {
            --primary: #0056b3;
            --primary-dark: #003d80;
            --secondary: #e74c3c;
            --accent: #f39c12;
            --light-bg: #f8f9fa;
            --text-dark: #2c3e50;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            color: var(--text-dark);
        }

        /* Preloader */
        #preloader {
            position: fixed;
            inset: 0;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        #preloader img {
            width: 80px;
        }

        /* Navbar */
        .navbar-top {
            background: var(--primary-dark);
            padding: 6px 0;
            font-size: 13px;
            color: #fff;
        }

        .navbar-top a {
            color: rgba(255, 255, 255, .8);
            text-decoration: none;
        }

        .navbar-top a:hover {
            color: #fff;
        }

        .navbar-main {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .1);
            padding: 0;
        }

        .navbar-main .navbar-brand img {
            height: 60px;
        }

        .navbar-main .nav-link {
            font-weight: 600;
            font-size: 13px;
            color: var(--text-dark) !important;
            padding: 20px 14px !important;
            text-transform: uppercase;
            letter-spacing: .5px;
            transition: color .2s;
        }

        .navbar-main .nav-link:hover,
        .navbar-main .nav-item.active>.nav-link {
            color: var(--primary) !important;
        }

        .navbar-main .dropdown-menu {
            border: none;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .15);
            border-radius: 0;
        }

        .navbar-main .dropdown-item {
            font-size: 13px;
            padding: 8px 20px;
        }

        .navbar-main .dropdown-item:hover {
            background: var(--primary);
            color: #fff;
        }

        .nav-ppdb .nav-link {
            background: var(--secondary) !important;
            color: #fff !important;
        }

        .nav-ppdb .nav-link:hover {
            background: #c0392b !important;
        }

        /* Hero Slider */
        .hero-swiper {
            position: relative;
        }

        .hero-swiper .swiper-slide {
            position: relative;
        }

        .hero-swiper .swiper-slide img {
            width: 100%;
            height: 500px;
            object-fit: cover;
        }

        .hero-caption {
            position: absolute;
            bottom: 60px;
            left: 60px;
            background: rgba(0, 0, 0, .55);
            padding: 20px 30px;
            max-width: 500px;
            border-left: 4px solid var(--secondary);
        }

        .hero-caption h2 {
            color: #fff;
            font-size: 22px;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .hero-caption .btn {
            background: var(--secondary);
            border: none;
            color: #fff;
        }

        .swiper-button-next,
        .swiper-button-prev {
            color: #fff !important;
        }

        .swiper-pagination-bullet-active {
            background: var(--secondary) !important;
        }

        /* Section Headers */
        .section-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-header h2 {
            font-size: 26px;
            font-weight: 700;
            color: var(--primary-dark);
            position: relative;
            display: inline-block;
            padding-bottom: 12px;
        }

        .section-header h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: var(--secondary);
        }

        /* Why Choose Cards */
        .why-card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .08);
            transition: transform .3s, box-shadow .3s;
            overflow: hidden;
            height: 100%;
        }

        .why-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, .15);
        }

        .why-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .why-card .card-body {
            padding: 20px;
        }

        .why-card .card-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--primary-dark);
        }

        .why-card .card-text {
            font-size: 13px;
            color: #666;
        }

        .why-card .btn-detail {
            font-size: 12px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .why-card .btn-detail:hover {
            color: var(--secondary);
        }

        /* Welcome Section */
        .welcome-section {
            background: var(--light-bg);
        }

        .welcome-section h3 {
            color: var(--primary-dark);
            font-weight: 700;
        }

        /* Gallery */
        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .gallery-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            transition: transform .4s;
        }

        .gallery-item:hover img {
            transform: scale(1.08);
        }

        .gallery-item .gallery-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 86, 179, .7);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity .3s;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            padding: 10px;
            text-align: center;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        /* News Cards */
        .news-card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, .08);
            overflow: hidden;
            height: 100%;
        }

        .news-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .news-card .news-date {
            font-size: 12px;
            color: var(--secondary);
            font-weight: 600;
        }

        .news-card .card-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .news-card .card-title a {
            color: inherit;
            text-decoration: none;
        }

        .news-card .card-title a:hover {
            color: var(--primary);
        }

        /* Sidebar */
        .sidebar-widget {
            margin-bottom: 25px;
        }

        .sidebar-widget .widget-title {
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            background: var(--primary-dark);
            padding: 10px 15px;
            margin-bottom: 0;
        }

        .sidebar-widget .widget-body {
            border: 1px solid #ddd;
            padding: 15px;
        }

        .sidebar-news-item {
            display: flex;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .sidebar-news-item:last-child {
            border-bottom: none;
        }

        .sidebar-news-item img {
            width: 60px;
            height: 55px;
            object-fit: cover;
            border-radius: 4px;
            flex-shrink: 0;
        }

        .sidebar-news-item h6 {
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
        }

        .sidebar-news-item h6 a {
            color: var(--text-dark);
            text-decoration: none;
        }

        .sidebar-news-item h6 a:hover {
            color: var(--primary);
        }

        .sidebar-news-item small {
            font-size: 11px;
            color: var(--secondary);
        }

        /* Breadcrumb */
        .page-header {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            padding: 30px 0;
            color: #fff;
        }

        .page-header h2 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }

        .page-header .breadcrumb {
            margin: 0;
            background: none;
            padding: 0;
        }

        .page-header .breadcrumb-item,
        .page-header .breadcrumb-item a {
            color: rgba(255, 255, 255, .8);
            font-size: 13px;
        }

        .page-header .breadcrumb-item.active {
            color: #fff;
        }

        .page-header .breadcrumb-item+.breadcrumb-item::before {
            color: rgba(255, 255, 255, .5);
        }

        /* Stats section */
        .stats-section {
            background: var(--primary-dark);
            color: #fff;
            padding: 30px 0;
        }

        .stat-item {
            text-align: center;
        }

        .stat-item .number {
            font-size: 36px;
            font-weight: 700;
            color: var(--accent);
        }

        .stat-item .label {
            font-size: 13px;
            opacity: .8;
        }

        /* Footer */
        .footer {
            background: #1a252f;
            color: rgba(255, 255, 255, .8);
            padding: 50px 0 0;
        }

        .footer h5 {
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--secondary);
            display: inline-block;
        }

        .footer ul {
            list-style: none;
            padding: 0;
        }

        .footer ul li {
            margin-bottom: 8px;
            font-size: 13px;
        }

        .footer ul li a {
            color: rgba(255, 255, 255, .7);
            text-decoration: none;
            transition: color .2s;
        }

        .footer ul li a:hover {
            color: var(--accent);
        }

        .footer .contact-item {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
            font-size: 13px;
            align-items: flex-start;
        }

        .footer .contact-item i {
            color: var(--accent);
            margin-top: 3px;
            width: 16px;
        }

        .footer-gallery {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 5px;
        }

        .footer-gallery img {
            width: 100%;
            height: 60px;
            object-fit: cover;
            border-radius: 3px;
        }

        .footer-bottom {
            background: #111;
            padding: 15px 0;
            margin-top: 40px;
        }

        .footer-bottom p {
            margin: 0;
            font-size: 12px;
            color: rgba(255, 255, 255, .5);
        }

        /* WhatsApp Float */
        .wa-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9000;
            width: 55px;
            height: 55px;
            background: #25d366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(37, 211, 102, .5);
            animation: pulse-wa 2s infinite;
        }

        .wa-float i {
            font-size: 28px;
            color: #fff;
        }

        @keyframes pulse-wa {

            0%,
            100% {
                box-shadow: 0 4px 15px rgba(37, 211, 102, .5);
            }

            50% {
                box-shadow: 0 4px 30px rgba(37, 211, 102, .8);
            }
        }

        /* Pagination */
        .pagination .page-link {
            color: var(--primary);
        }

        .pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
        }

        /* Alert */
        .polling-form .form-check-label {
            font-size: 14px;
        }

        /* Responsive */
        @media(max-width:991px) {
            .hero-swiper .swiper-slide img {
                height: 280px;
            }

            .hero-caption {
                bottom: 20px;
                left: 20px;
                padding: 12px 16px;
            }

            .hero-caption h2 {
                font-size: 15px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <!-- Preloader -->
    <div id="preloader">
        <div class="text-center">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2 text-muted small">Memuat...</p>
        </div>
    </div>

    <!-- Top Bar -->
    <div class="navbar-top d-none d-lg-block">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-map-marker-alt me-2"></i>{{ setting('address') }}
                </div>
                <div>
                    <a href="tel:{{ setting('phone') }}" class="me-3"><i
                            class="fas fa-phone me-1"></i>{{ setting('phone') }}</a>
                    <a href="mailto:{{ setting('email') }}"><i
                            class="fas fa-envelope me-1"></i>{{ setting('email') }}</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <nav class="navbar navbar-expand-lg navbar-main sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo/logo.png') }}" alt="{{ setting('site_name') }}">
            </a>
            <h1>{{ setting('site_name') }}</h1>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Profil</a>
                        <ul class="dropdown-menu">
                            @php
                                $pages = App\Models\Page::where('is_active', true)->orderBy('title')->get();
                            @endphp
                            @foreach ($pages as $page)
                                <li>
                                    <a href="{{ route('page.show', $page->slug) }}" class="dropdown-item">
                                        {{ $page->title }}
                                    </a>
                                </li>
                            @endforeach

                            <li>
                                <a class="dropdown-item" href="{{ route('tenaga-pengajar') }}">
                                    Tenaga Pengajar
                                </a>
                            </li>

                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Informasi</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('berita.index') }}">Berita</a></li>
                            <li><a class="dropdown-item" href="{{ route('agenda.index') }}">Agenda</a></li>
                            <li><a class="dropdown-item" href="{{ route('download.index') }}">Download</a></li>
                            <li><a class="dropdown-item" href="{{ route('galeri-foto') }}">Galeri Foto</a></li>
                            <li><a class="dropdown-item" href="{{ route('galeri-video') }}">Galeri Video</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('alumni') }}">Alumni</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('testimonial') }}">Testimonial</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('kontak') }}">Kontak</a></li>
                    @if (setting('ppdb_active'))
                        <li class="nav-item nav-ppdb">
                            <a class="nav-link" href="{{ route('ppdb') }}">SPMB {{ setting('ppdb_year') }}</a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.login') }}">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <img src="{{ asset('images/logo/logo.png') }}" alt="Logo"
                        style="height:60px;margin-bottom:15px;">
                    <h5>{{ setting('site_name') }}</h5>
                    <div class="contact-item"><i
                            class="fas fa-map-marker-alt"></i><span>{{ setting('address') }}</span></div>
                    <div class="contact-item"><i class="fas fa-phone"></i><a href="tel:{{ setting('phone') }}"
                            class="text-white-50">{{ setting('phone') }}</a></div>
                    <div class="contact-item"><i class="fas fa-mobile-alt"></i><a href="tel:{{ setting('mobile') }}"
                            class="text-white-50">{{ setting('mobile') }}</a></div>
                    <div class="contact-item"><i class="fas fa-envelope"></i><a href="mailto:{{ setting('email') }}"
                            class="text-white-50">{{ setting('email') }}</a></div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Navigasi</h5>
                    <ul>
                        <li><a href="{{ route('alumni') }}">Alumni</a></li>
                        <li><a href="{{ route('berita.index') }}">Berita</a></li>
                        <li><a href="{{ route('agenda.index') }}">Agenda</a></li>
                        <li><a href="{{ route('faq') }}">FAQ</a></li>
                        <li><a href="{{ route('sitemap') }}">Sitemap</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Agenda Terbaru</h5>
                    @foreach (\App\Models\Agenda::where('is_active', true)->orderBy('event_date', 'desc')->take(3)->get() as $agenda)
                        <div class="mb-2">
                            <a href="{{ route('agenda.show', $agenda->slug) }}" class="text-white-50"
                                style="font-size:13px;text-decoration:none;">
                                <i class="fas fa-calendar-alt me-1"
                                    style="color:var(--accent)"></i>{{ $agenda->title }}
                            </a>
                            <div style="font-size:11px;color:#aaa;margin-left:16px;">
                                {{ \Carbon\Carbon::parse($agenda->event_date)->translatedFormat('d F Y') }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Galeri Foto</h5>
                    <div class="footer-gallery">
                        @foreach (\App\Models\Gallery::where('is_active', true)->take(6)->get() as $g)
                            <a href="{{ route('galeri-foto') }}">
                                <img src="{{ asset('storage/galleries/' . $g->image) }}" alt="{{ $g->title }}"
                                    onerror="this.src='https://placehold.co/100x60?text=SDK'">
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p>Copyright &copy; {{ date('Y') }} {{ setting('site_name') }} All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p>Developed with <i class="fas fa-heart text-danger"></i> using Laravel 12 & Bootstrap 5</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/{{ setting('whatsapp') }}/?text=Haloo...saya ingin mendapatkan informasi tentang sekolah ini, bisa dibantu?"
        target="_blank" class="wa-float" title="Hubungi via WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        // Hide preloader
        window.addEventListener('load', () => {
            document.getElementById('preloader').style.display = 'none';
        });
        // Init Fancybox
        Fancybox.bind('[data-fancybox]', {});
    </script>
    @stack('scripts')
</body>

</html>
