@extends('layouts.frontend')
@section('title', 'Testimonial - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <h2>Testimonial</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Testimonial</li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="row g-4">
                    @forelse($testimonials as $item)
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100" style="border-left:4px solid #0056b3 !important;">
                            <div class="card-body p-4">
                                <div class="mb-3">
                                    @for($i=1; $i<=5; $i++)
                                    <i class="fas fa-star" style="color:{{ $i <= $item->rating ? '#f39c12' : '#ddd' }};font-size:14px;"></i>
                                    @endfor
                                </div>
                                <p style="font-size:14px;color:#444;font-style:italic;line-height:1.8;">
                                    <i class="fas fa-quote-left text-primary me-2" style="opacity:.4;"></i>
                                    {{ $item->content }}
                                    <i class="fas fa-quote-right text-primary ms-2" style="opacity:.4;"></i>
                                </p>
                                <div class="d-flex align-items-center gap-3 mt-3">
                                    <img src="{{ $item->photo ? asset('storage/testimonials/'.$item->photo) : 'https://placehold.co/50x50?text='.urlencode(substr($item->name,0,1)) }}"
                                        style="width:45px;height:45px;border-radius:50%;object-fit:cover;"
                                        onerror="this.src='https://placehold.co/45x45?text=T'" alt="{{ $item->name }}">
                                    <div>
                                        <strong style="font-size:13px;display:block;">{{ $item->name }}</strong>
                                        <small class="text-muted">{{ $item->title }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12"><div class="alert alert-info">Belum ada testimonial.</div></div>
                    @endforelse
                </div>
                <div class="mt-4">{{ $testimonials->links() }}</div>
            </div>
            <div class="col-lg-3">
                @include('frontend.partials.sidebar')
            </div>
        </div>
    </div>
</section>
@endsection
