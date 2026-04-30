@extends('layouts.frontend')
@section('title', $news->title . ' - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <h2>Berita</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('berita.index') }}">Berita</a></li>
                <li class="breadcrumb-item active">{{ Str::limit($news->title, 40) }}</li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <article class="card shadow-sm border-0">
                    @if($news->image)
                    <img src="{{ asset('storage/news/'.$news->image) }}" class="card-img-top"
                        alt="{{ $news->title }}" style="max-height:400px;object-fit:cover;"
                        onerror="this.src='https://placehold.co/800x400?text=Berita'">
                    @endif
                    <div class="card-body p-4">
                        <h1 style="font-size:22px;font-weight:700;color:#1a252f;line-height:1.4;">{{ $news->title }}</h1>
                        <div class="d-flex gap-3 my-3" style="font-size:13px;color:#888;">
                            <span><i class="fas fa-calendar-alt me-1 text-danger"></i>
                                {{ \Carbon\Carbon::parse($news->published_at)->translatedFormat('d F Y') }}
                            </span>
                            <span><i class="fas fa-user me-1 text-primary"></i>Admin</span>
                        </div>
                        <hr>
                        <div class="news-content" style="font-size:14px;line-height:1.9;color:#444;">
                            {!! $news->content !!}
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('berita.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
                            <div class="d-flex gap-2">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                                    target="_blank" class="btn btn-sm btn-primary" style="background:#1877f2;border-color:#1877f2;">
                                    <i class="fab fa-facebook-f me-1"></i>Share
                                </a>
                                <a href="https://wa.me/?text={{ urlencode($news->title . ' ' . request()->url()) }}"
                                    target="_blank" class="btn btn-sm" style="background:#25d366;border-color:#25d366;color:#fff;">
                                    <i class="fab fa-whatsapp me-1"></i>Share
                                </a>
                            </div>
                        </div>
                    </div>
                </article>

                {{-- Related News --}}
                @if($related->count())
                <div class="mt-4">
                    <h4 style="font-size:18px;font-weight:700;color:#1a252f;border-left:4px solid #e74c3c;padding-left:12px;margin-bottom:20px;">
                        Berita Terkait
                    </h4>
                    <div class="row g-3">
                        @foreach($related as $item)
                        <div class="col-md-4">
                            <div class="news-card card h-100">
                                <img src="{{ $item->image ? asset('storage/news/'.$item->image) : 'https://placehold.co/300x150?text=Berita' }}"
                                    alt="{{ $item->title }}" style="height:120px;object-fit:cover;"
                                    onerror="this.src='https://placehold.co/300x150?text=Berita'">
                                <div class="card-body p-2">
                                    <div class="news-date mb-1" style="font-size:11px;">
                                        {{ \Carbon\Carbon::parse($item->published_at)->translatedFormat('d M Y') }}
                                    </div>
                                    <h6 class="card-title" style="font-size:13px;">
                                        <a href="{{ route('berita.show', $item->slug) }}" class="text-dark text-decoration-none">
                                            {{ Str::limit($item->title, 60) }}
                                        </a>
                                    </h6>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <div class="col-lg-4">
                @include('frontend.partials.sidebar')
            </div>
        </div>
    </div>
</section>
@endsection
