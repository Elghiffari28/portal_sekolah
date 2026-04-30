@extends('layouts.frontend')
@section('title', 'Tenaga Pengajar - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <h2>Tenaga Pengajar</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Tenaga Pengajar</li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="row g-4">
                    @forelse($teachers as $teacher)
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="card border-0 shadow-sm text-center h-100">
                            <div class="card-body p-3">
                                <img src="{{ $teacher->photo ? asset('storage/teachers/'.$teacher->photo) : 'https://placehold.co/120x120?text='.urlencode(substr($teacher->name,0,1)) }}"
                                    alt="{{ $teacher->name }}"
                                    style="width:100px;height:100px;border-radius:50%;object-fit:cover;border:3px solid #e8f0fe;margin-bottom:12px;"
                                    onerror="this.src='https://placehold.co/100x100?text=G'">
                                <h6 style="font-size:13px;font-weight:700;color:#1a252f;margin-bottom:4px;">{{ $teacher->name }}</h6>
                                <span class="badge bg-light text-primary" style="font-size:11px;border:1px solid #0056b3;">{{ $teacher->position }}</span>
                                @if($teacher->education)
                                <p class="mt-2 mb-0" style="font-size:11px;color:#888;">{{ $teacher->education }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12"><div class="alert alert-info">Belum ada data tenaga pengajar.</div></div>
                    @endforelse
                </div>
                <div class="mt-4">{{ $teachers->links() }}</div>
            </div>
            <div class="col-lg-3">
                @include('frontend.partials.sidebar')
            </div>
        </div>
    </div>
</section>
@endsection
