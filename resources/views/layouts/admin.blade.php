<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CMS Admin') - {{ setting('site_name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root { --sidebar-width: 260px; --primary: #0056b3; --primary-dark: #003d80; }
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; }
        .sidebar {
            width: var(--sidebar-width); height: 100vh; position: fixed; top: 0; left: 0;
            background: linear-gradient(180deg, #0f2233, #1a3c5a);
            overflow-y: auto; z-index: 1000; transition: transform .3s;
        }
        .sidebar-brand {
            padding: 20px 15px; border-bottom: 1px solid rgba(255,255,255,.1);
            text-align: center;
        }
        .sidebar-brand img { height: 50px; }
        .sidebar-brand small { color: rgba(255,255,255,.6); font-size: 11px; display: block; margin-top: 5px; }
        .sidebar-nav { padding: 10px 0; }
        .nav-section { padding: 8px 15px 4px; font-size: 10px; color: rgba(255,255,255,.4); text-transform: uppercase; letter-spacing: 1px; }
        .sidebar-nav .nav-link {
            color: rgba(255,255,255,.75); padding: 9px 20px; font-size: 13px; display: flex; align-items: center; gap: 10px;
            border-left: 3px solid transparent; transition: all .2s;
        }
        .sidebar-nav .nav-link:hover, .sidebar-nav .nav-link.active {
            color: #fff; background: rgba(255,255,255,.08); border-left-color: #3498db;
        }
        .sidebar-nav .nav-link i { width: 18px; text-align: center; font-size: 14px; }
        .sidebar-nav .badge-count { background: #e74c3c; color: #fff; font-size: 10px; padding: 2px 6px; border-radius: 10px; margin-left: auto; }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar {
            background: #fff; border-bottom: 1px solid #e0e0e0;
            padding: 12px 25px; display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100; box-shadow: 0 1px 5px rgba(0,0,0,.05);
        }
        .topbar h1 { font-size: 18px; font-weight: 700; margin: 0; color: var(--primary-dark); }
        .content-area { padding: 25px; }
        .card-stat { border: none; border-radius: 10px; overflow: hidden; }
        .card-stat .card-body { padding: 20px; }
        .card-stat .stat-icon { width: 55px; height: 55px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; color: #fff; }
        .card-stat .stat-num { font-size: 28px; font-weight: 700; }
        .card-stat .stat-label { font-size: 12px; color: #666; }
        .table th { font-size: 12px; text-transform: uppercase; letter-spacing: .5px; background: #f8f9fa; }
        .table td { font-size: 13px; vertical-align: middle; }
        .btn-action { padding: 4px 10px; font-size: 12px; }
        .form-label { font-size: 13px; font-weight: 600; }
        .form-control, .form-select { font-size: 13px; }
        @media(max-width:991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('images/logo/logo.png') }}" alt="Logo">
            <small>CMS Admin Panel</small>
        </div>
        <div class="sidebar-nav">
            <div class="nav-section">Dashboard</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>

            <div class="nav-section">Konten Utama</div>
            <a href="{{ route('admin.berita.index') }}" class="nav-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                <i class="fas fa-newspaper"></i> Berita
            </a>
            <a href="{{ route('admin.agenda.index') }}" class="nav-link {{ request()->routeIs('admin.agenda.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Agenda
            </a>
            <a href="{{ route('admin.halaman.index') }}" class="nav-link {{ request()->routeIs('admin.halaman.*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i> Halaman Statis
            </a>
            <a href="{{ route('admin.banner.index') }}" class="nav-link {{ request()->routeIs('admin.banner.*') ? 'active' : '' }}">
                <i class="fas fa-images"></i> Banner/Slider
            </a>

            <div class="nav-section">Media</div>
            <a href="{{ route('admin.galeri.index') }}" class="nav-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                <i class="fas fa-photo-video"></i> Galeri Foto
            </a>
            <a href="{{ route('admin.video.index') }}" class="nav-link {{ request()->routeIs('admin.video.*') ? 'active' : '' }}">
                <i class="fas fa-video"></i> Galeri Video
            </a>
            <a href="{{ route('admin.download.index') }}" class="nav-link {{ request()->routeIs('admin.download.*') ? 'active' : '' }}">
                <i class="fas fa-download"></i> Download
            </a>

            <div class="nav-section">Profil Sekolah</div>
            <a href="{{ route('admin.guru.index') }}" class="nav-link {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">
                <i class="fas fa-chalkboard-teacher"></i> Tenaga Pengajar
            </a>
            <a href="{{ route('admin.prestasi.index') }}" class="nav-link {{ request()->routeIs('admin.prestasi.*') ? 'active' : '' }}">
                <i class="fas fa-trophy"></i> Prestasi
            </a>
            <a href="{{ route('admin.alumni.index') }}" class="nav-link {{ request()->routeIs('admin.alumni.*') ? 'active' : '' }}">
                <i class="fas fa-user-graduate"></i> Alumni
            </a>
            <a href="{{ route('admin.testimonial.index') }}" class="nav-link {{ request()->routeIs('admin.testimonial.*') ? 'active' : '' }}">
                <i class="fas fa-quote-right"></i> Testimonial
            </a>

            <div class="nav-section">Interaksi</div>
            <a href="{{ route('admin.pesan.index') }}" class="nav-link {{ request()->routeIs('admin.pesan.*') ? 'active' : '' }}">
                <i class="fas fa-envelope"></i> Pesan Kontak
                @php $unread = \App\Models\ContactMessage::where('is_read',false)->count(); @endphp
                @if($unread > 0)<span class="badge-count">{{ $unread }}</span>@endif
            </a>
            <a href="{{ route('admin.ppdb.index') }}" class="nav-link {{ request()->routeIs('admin.ppdb.*') ? 'active' : '' }}">
                <i class="fas fa-user-plus"></i> Data PPDB
            </a>
            <a href="{{ route('admin.polling.index') }}" class="nav-link {{ request()->routeIs('admin.polling.*') ? 'active' : '' }}">
                <i class="fas fa-poll"></i> Polling
            </a>

            <div class="nav-section">Konfigurasi</div>
            <a href="{{ route('admin.pengaturan.index') }}" class="nav-link {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i> Pengaturan
            </a>

            <div class="nav-section">Aksi</div>
            <a href="{{ route('home') }}" class="nav-link" target="_blank">
                <i class="fas fa-globe"></i> Lihat Website
            </a>
            <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent" style="cursor:pointer;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1>@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted" style="font-size:13px;"><i class="fas fa-user me-1"></i>{{ auth()->user()->name }}</span>
            </div>
        </div>

        <div class="content-area">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('show');
        });
    </script>
    @stack('scripts')
</body>
</html>
