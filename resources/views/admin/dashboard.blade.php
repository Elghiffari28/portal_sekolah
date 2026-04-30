@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card card-stat shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:linear-gradient(135deg,#0056b3,#1a73e8);">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div>
                    <div class="stat-num">{{ $stats['news'] }}</div>
                    <div class="stat-label">Total Berita</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-stat shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:linear-gradient(135deg,#27ae60,#2ecc71);">
                    <i class="fas fa-images"></i>
                </div>
                <div>
                    <div class="stat-num">{{ $stats['gallery'] }}</div>
                    <div class="stat-label">Galeri Foto</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-stat shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:linear-gradient(135deg,#e74c3c,#c0392b);">
                    <i class="fas fa-envelope"></i>
                </div>
                <div>
                    <div class="stat-num">{{ $stats['messages'] }}</div>
                    <div class="stat-label">Pesan Masuk</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-stat shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:linear-gradient(135deg,#f39c12,#e67e22);">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div>
                    <div class="stat-num">{{ $stats['ppdb'] }}</div>
                    <div class="stat-label">Pendaftar PPDB</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent News -->
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center" style="background:#fff;">
                <h6 class="mb-0 fw-bold"><i class="fas fa-newspaper me-2 text-primary"></i>Berita Terbaru</h6>
                <a href="{{ route('admin.berita.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Judul</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach($recentNews as $news)
                        <tr>
                            <td><span style="font-size:13px;">{{ Str::limit($news->title, 50) }}</span></td>
                            <td style="white-space:nowrap;font-size:12px;">{{ $news->published_at ? \Carbon\Carbon::parse($news->published_at)->format('d/m/Y') : '-' }}</td>
                            <td>
                                <span class="badge {{ $news->is_published ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $news->is_published ? 'Aktif' : 'Draft' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.berita.edit', $news->id) }}" class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Messages & Quick Links -->
    <div class="col-lg-5">
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center" style="background:#fff;">
                <h6 class="mb-0 fw-bold"><i class="fas fa-envelope me-2 text-danger"></i>Pesan Terbaru</h6>
                <a href="{{ route('admin.pesan.index') }}" class="btn btn-sm btn-outline-secondary">Semua</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Nama</th><th>Subjek</th><th></th></tr></thead>
                    <tbody>
                        @forelse($recentMessages as $msg)
                        <tr class="{{ !$msg->is_read ? 'table-warning' : '' }}">
                            <td style="font-size:12px;">{{ $msg->name }}</td>
                            <td style="font-size:12px;">{{ Str::limit($msg->subject, 30) }}</td>
                            <td><a href="{{ route('admin.pesan.show', $msg->id) }}" class="btn btn-info btn-action text-white"><i class="fas fa-eye"></i></a></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted" style="font-size:13px;">Belum ada pesan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card shadow-sm">
            <div class="card-header" style="background:#fff;">
                <h6 class="mb-0 fw-bold"><i class="fas fa-bolt me-2 text-warning"></i>Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6"><a href="{{ route('admin.berita.create') }}" class="btn btn-outline-primary btn-sm w-100"><i class="fas fa-plus me-1"></i>Berita Baru</a></div>
                    <div class="col-6"><a href="{{ route('admin.galeri.create') }}" class="btn btn-outline-success btn-sm w-100"><i class="fas fa-image me-1"></i>Upload Foto</a></div>
                    <div class="col-6"><a href="{{ route('admin.agenda.create') }}" class="btn btn-outline-info btn-sm w-100"><i class="fas fa-calendar me-1"></i>Tambah Agenda</a></div>
                    <div class="col-6"><a href="{{ route('admin.pengaturan.index') }}" class="btn btn-outline-secondary btn-sm w-100"><i class="fas fa-cog me-1"></i>Pengaturan</a></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
