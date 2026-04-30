@extends('layouts.frontend')
@section('title', $page->title . ' - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <h2>{{ $page->title }}</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">{{ $page->title }}</li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h2 style="font-size:22px;font-weight:700;color:#1a252f;border-left:4px solid #e74c3c;padding-left:12px;margin-bottom:20px;">
                            {{ $page->title }}
                        </h2>
                        <div class="page-content" style="font-size:14px;line-height:1.9;color:#444;">
                            {!! $page->content !!}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                @include('frontend.partials.sidebar')
            </div>
        </div>
    </div>
</section>
@endsection
