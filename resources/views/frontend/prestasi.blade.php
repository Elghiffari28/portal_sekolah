@extends('layouts.frontend')
@section('title', 'Prestasi - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <h2>Prestasi</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Prestasi</li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                @php
                $levelColors = ['sekolah'=>'secondary','kota'=>'info','provinsi'=>'warning','nasional'=>'primary','internasional'=>'danger'];
                @endphp
                <div class="row g-4">
                    @forelse($achievements as $item)
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            @if($item->image)
                            <img src="{{ asset('storage/achievements/'.$item->image) }}" alt="{{ $item->title }}"
                                style="height:160px;object-fit:cover;border-radius:8px 8px 0 0;"
                                onerror="this.src='https://placehold.co/400x160?text=Prestasi'">
                            @endif
                            <div class="card-body p-3">
                                <div class="d-flex gap-2 mb-2 flex-wrap">
                                    <span class="badge bg-{{ $levelColors[$item->level] ?? 'secondary' }}">{{ ucfirst($item->level) }}</span>
                                    <span class="badge bg-light text-dark border">{{ $item->year }}</span>
                                    <span class="badge bg-light text-dark border">{{ $item->category }}</span>
                                </div>
                                <h6 style="font-size:14px;font-weight:700;color:#1a252f;">{{ $item->title }}</h6>
                                @if($item->student_name)
                                <p style="font-size:12px;color:#666;margin-bottom:4px;">
                                    <i class="fas fa-user me-1 text-primary"></i>{{ $item->student_name }}
                                    @if($item->class) — Kelas {{ $item->class }} @endif
                                </p>
                                @endif
                                @if($item->description)
                                <p style="font-size:12px;color:#888;">{{ Str::limit($item->description, 100) }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12"><div class="alert alert-info">Belum ada data prestasi.</div></div>
                    @endforelse
                </div>
                <div class="mt-4">{{ $achievements->links() }}</div>
            </div>
            <div class="col-lg-3">
                @include('frontend.partials.sidebar')
            </div>
        </div>
    </div>
</section>
@endsection
