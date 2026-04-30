@extends('layouts.frontend')
@section('title', 'Download - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Download</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Download</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                @if($categories->count())
                <div class="mb-3 d-flex flex-wrap gap-2">
                    <a href="{{ route('download.index') }}" class="btn btn-sm {{ !request('cat') ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
                    @foreach($categories as $cat)
                    <a href="{{ route('download.index', ['cat'=>$cat]) }}" class="btn btn-sm {{ request('cat')==$cat ? 'btn-primary' : 'btn-outline-primary' }}">{{ $cat }}</a>
                    @endforeach
                </div>
                @endif
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Nama File</th><th>Kategori</th><th>Unduhan</th><th>Aksi</th></tr></thead>
                            <tbody>
                                @forelse($downloads as $file)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="fas fa-file-alt fa-lg text-primary"></i>
                                            <div>
                                                <div style="font-size:13px;font-weight:600;">{{ $file->title }}</div>
                                                @if($file->description)<small class="text-muted">{{ Str::limit($file->description,60) }}</small>@endif
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-secondary">{{ $file->category ?? 'Umum' }}</span></td>
                                    <td style="font-size:12px;">{{ $file->download_count }}x</td>
                                    <td>
                                        <a href="{{ route('download.file', $file->id) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-download me-1"></i>Unduh
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada file tersedia.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="mt-3">{{ $downloads->links() }}</div>
            </div>
            <div class="col-lg-4">@include('frontend.partials.sidebar')</div>
        </div>
    </div>
</section>
@endsection
