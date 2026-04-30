@extends('layouts.frontend')
@section('title', 'Alumni - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <h2>Alumni</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Alumni</li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="row g-4">
                    @forelse($alumni as $item)
                    <div class="col-md-4 col-sm-6">
                        <div class="card border-0 shadow-sm h-100 text-center">
                            <div class="card-body p-4">
                                <img src="{{ $item->photo ? asset('storage/alumni/'.$item->photo) : 'https://placehold.co/100x100?text='.urlencode(substr($item->name,0,1)) }}"
                                    alt="{{ $item->name }}"
                                    style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid #0056b3;margin-bottom:12px;"
                                    onerror="this.src='https://placehold.co/80x80?text=A'">
                                <h6 style="font-size:14px;font-weight:700;color:#1a252f;">{{ $item->name }}</h6>
                                <span class="badge bg-primary mb-2">Angkatan {{ $item->graduation_year }}</span>
                                @if($item->current_school)
                                <p style="font-size:12px;color:#666;">{{ $item->current_school }}</p>
                                @endif
                                @if($item->story)
                                <p style="font-size:12px;color:#888;font-style:italic;">"{{ Str::limit($item->story, 100) }}"</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12"><div class="alert alert-info">Belum ada data alumni.</div></div>
                    @endforelse
                </div>
                <div class="mt-4">{{ $alumni->links() }}</div>
            </div>
            <div class="col-lg-3">
                @include('frontend.partials.sidebar')
            </div>
        </div>
    </div>
</section>
@endsection
