@extends('layouts.frontend')
@section('title', 'Berita - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <h2>Berita</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Berita</li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="row g-4">
                    @forelse($news as $item)
                    <div class="col-md-6">
                        <div class="news-card card h-100">
                            <img src="{{ $item->image ? asset('storage/news/'.$item->image) : 'https://placehold.co/400x200?text=Berita' }}"
                                alt="{{ $item->title }}"
                                onerror="this.src='https://placehold.co/400x200?text=Berita'">
                            <div class="card-body">
                                <div class="news-date mb-1">
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    {{ \Carbon\Carbon::parse($item->published_at)->translatedFormat('d F Y') }}
                                </div>
                                <h5 class="card-title">
                                    <a href="{{ route('berita.show', $item->slug) }}">{{ Str::limit($item->title, 70) }}</a>
                                </h5>
                                <p class="card-text" style="font-size:13px;color:#666;">{{ Str::limit($item->excerpt, 100) }}</p>
                                <a href="{{ route('berita.show', $item->slug) }}" class="btn btn-sm btn-outline-primary">
                                    Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="alert alert-info">Belum ada berita.</div>
                    </div>
                    @endforelse
                </div>
                <div class="mt-4">
                    {{ $news->links() }}
                </div>
            </div>

            <div class="col-lg-4">
                @include('frontend.partials.sidebar')
            </div>
        </div>
    </div>
</section>
@endsection
