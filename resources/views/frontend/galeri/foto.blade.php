@extends('layouts.frontend')
@section('title', 'Galeri Foto - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <h2>Galeri Foto</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Galeri Foto</li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                {{-- Category Filter --}}
                @if($categories->count())
                <div class="mb-4 d-flex flex-wrap gap-2">
                    <a href="{{ route('galeri-foto') }}" class="btn btn-sm {{ !request('category') ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
                    @foreach($categories as $cat)
                    <a href="{{ route('galeri-foto') }}?category={{ urlencode($cat) }}"
                        class="btn btn-sm {{ request('category') == $cat ? 'btn-primary' : 'btn-outline-primary' }}">
                        {{ $cat }}
                    </a>
                    @endforeach
                </div>
                @endif

                <div class="row g-3">
                    @forelse($galleries as $gallery)
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="gallery-item">
                            <a href="{{ asset('storage/galleries/'.$gallery->image) }}"
                                data-fancybox="gallery" data-caption="{{ $gallery->title }}">
                                <img src="{{ asset('storage/galleries/'.$gallery->image) }}"
                                    alt="{{ $gallery->title }}"
                                    onerror="this.src='https://placehold.co/300x200?text={{ urlencode($gallery->title) }}'">
                                <div class="gallery-overlay">
                                    <i class="fas fa-search-plus fa-2x mb-2"></i>
                                    <span>{{ Str::limit($gallery->title, 30) }}</span>
                                </div>
                            </a>
                        </div>
                        <p style="font-size:12px;text-align:center;margin-top:5px;color:#555;">{{ $gallery->title }}</p>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="alert alert-info">Belum ada foto di galeri.</div>
                    </div>
                    @endforelse
                </div>
                <div class="mt-4">{{ $galleries->links() }}</div>
            </div>

            <div class="col-lg-3">
                @include('frontend.partials.sidebar')
            </div>
        </div>
    </div>
</section>
@endsection
