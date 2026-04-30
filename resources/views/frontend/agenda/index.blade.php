@extends('layouts.frontend')
@section('title', 'Agenda - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Agenda</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Agenda</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                @forelse($agendas as $item)
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body d-flex gap-3 align-items-start">
                        <div class="text-center flex-shrink-0" style="background:var(--primary);color:#fff;border-radius:8px;padding:10px 16px;min-width:65px;">
                            <div style="font-size:22px;font-weight:700;line-height:1;">{{ \Carbon\Carbon::parse($item->event_date)->format('d') }}</div>
                            <div style="font-size:11px;text-transform:uppercase;">{{ \Carbon\Carbon::parse($item->event_date)->translatedFormat('M Y') }}</div>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="mb-1" style="font-size:15px;font-weight:700;">
                                <a href="{{ route('agenda.show', $item->slug) }}" class="text-dark text-decoration-none">{{ $item->title }}</a>
                            </h5>
                            @if($item->location)
                            <p class="mb-1" style="font-size:12px;color:#888;"><i class="fas fa-map-marker-alt me-1 text-danger"></i>{{ $item->location }}</p>
                            @endif
                            @if($item->event_time)
                            <p class="mb-1" style="font-size:12px;color:#888;"><i class="fas fa-clock me-1 text-primary"></i>{{ $item->event_time }}</p>
                            @endif
                            @if($item->description)
                            <p class="mb-0 text-muted" style="font-size:13px;">{{ Str::limit($item->description, 120) }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="alert alert-info"><i class="fas fa-info-circle me-2"></i>Belum ada agenda tersedia.</div>
                @endforelse
                <div class="mt-2">{{ $agendas->links() }}</div>
            </div>
            <div class="col-lg-4">
                @include('frontend.partials.sidebar')
            </div>
        </div>
    </div>
</section>
@endsection
