@extends('layouts.frontend')
@section('title', 'Galeri Video - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <h2>Galeri Video</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Galeri Video</li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="row g-4">
                    @forelse($videos as $video)
                    <div class="col-md-6 col-lg-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="position-relative">
                                <img src="{{ $video->thumbnail_url ?? 'https://placehold.co/480x270?text=Video' }}"
                                    alt="{{ $video->title }}"
                                    style="width:100%;height:180px;object-fit:cover;border-radius:8px 8px 0 0;">
                                <a href="{{ $video->youtube_url }}" data-fancybox="videos"
                                    class="position-absolute top-50 start-50 translate-middle"
                                    style="width:55px;height:55px;background:rgba(255,0,0,.85);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:22px;text-decoration:none;">
                                    <i class="fas fa-play ms-1"></i>
                                </a>
                            </div>
                            <div class="card-body p-3">
                                <h6 style="font-size:13px;font-weight:700;color:#1a252f;">{{ $video->title }}</h6>
                                @if($video->description)
                                <p style="font-size:12px;color:#777;">{{ Str::limit($video->description, 80) }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12"><div class="alert alert-info">Belum ada video.</div></div>
                    @endforelse
                </div>
                <div class="mt-4">{{ $videos->links() }}</div>
            </div>

            <div class="col-lg-3">
                @include('frontend.partials.sidebar')
            </div>
        </div>
    </div>
</section>
@endsection
