@extends('layouts.frontend')
@section('title', $agenda->title . ' - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>{{ Str::limit($agenda->title, 50) }}</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('agenda.index') }}">Agenda</a></li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h2 style="font-size:22px;font-weight:700;color:#1a252f;">{{ $agenda->title }}</h2>
                        <hr>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:40px;height:40px;background:var(--primary);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                                        <i class="fas fa-calendar-alt text-white"></i>
                                    </div>
                                    <div>
                                        <div style="font-size:11px;color:#888;text-transform:uppercase;">Tanggal</div>
                                        <div style="font-size:14px;font-weight:600;">{{ \Carbon\Carbon::parse($agenda->event_date)->translatedFormat('d F Y') }}</div>
                                    </div>
                                </div>
                            </div>
                            @if($agenda->event_time)
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:40px;height:40px;background:var(--secondary);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                                        <i class="fas fa-clock text-white"></i>
                                    </div>
                                    <div>
                                        <div style="font-size:11px;color:#888;text-transform:uppercase;">Waktu</div>
                                        <div style="font-size:14px;font-weight:600;">{{ $agenda->event_time }} WIB</div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @if($agenda->location)
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:40px;height:40px;background:#27ae60;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                                        <i class="fas fa-map-marker-alt text-white"></i>
                                    </div>
                                    <div>
                                        <div style="font-size:11px;color:#888;text-transform:uppercase;">Lokasi</div>
                                        <div style="font-size:14px;font-weight:600;">{{ $agenda->location }}</div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        @if($agenda->description)
                        <div style="font-size:14px;line-height:1.8;color:#444;">{!! nl2br(e($agenda->description)) !!}</div>
                        @endif
                        <div class="mt-3">
                            <a href="{{ route('agenda.index') }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Kembali ke Agenda
                            </a>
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
