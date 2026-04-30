@extends('layouts.frontend')
@section('title', 'Hasil Polling - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Hasil Polling</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Polling</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                @if($polling)
                <div class="card border-0 shadow-sm">
                    <div class="card-header" style="background:var(--primary);color:#fff;">
                        <h5 class="mb-0" style="font-size:16px;"><i class="fas fa-poll me-2"></i>{{ $polling->question }}</h5>
                    </div>
                    <div class="card-body p-4">
                        @php $totalVotes = $polling->options->sum('votes'); @endphp
                        @foreach($polling->options as $opt)
                        @php $pct = $totalVotes > 0 ? round(($opt->votes / $totalVotes) * 100) : 0; @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span style="font-size:14px;font-weight:600;">{{ $opt->option }}</span>
                                <span style="font-size:13px;color:var(--secondary);font-weight:700;">{{ $pct }}% ({{ $opt->votes }} suara)</span>
                            </div>
                            <div class="progress" style="height:22px;border-radius:4px;">
                                <div class="progress-bar" role="progressbar"
                                     style="width:{{ $pct }}%;background:linear-gradient(90deg,var(--primary),var(--primary-dark));">
                                    @if($pct > 10){{ $pct }}%@endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted" style="font-size:13px;"><i class="fas fa-users me-1"></i>Total suara: <strong>{{ $totalVotes }}</strong></span>
                            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mt-3">
                    <div class="card-header" style="background:#f8f9fa;font-weight:700;font-size:14px;">
                        <i class="fas fa-vote-yea me-2 text-primary"></i>Berikan Suara Anda
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                        <div class="alert alert-success" style="font-size:13px;">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                        <div class="alert alert-warning" style="font-size:13px;">{{ session('error') }}</div>
                        @endif
                        <form action="{{ route('polling.vote') }}" method="POST">
                            @csrf
                            @foreach($polling->options as $opt)
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="option_id" value="{{ $opt->id }}" id="opt_{{ $opt->id }}">
                                <label class="form-check-label" for="opt_{{ $opt->id }}" style="font-size:14px;">{{ $opt->option }}</label>
                            </div>
                            @endforeach
                            <button type="submit" class="btn btn-primary btn-sm mt-2">
                                <i class="fas fa-paper-plane me-1"></i>Kirim Suara
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <div class="alert alert-info"><i class="fas fa-info-circle me-2"></i>Belum ada polling aktif saat ini.</div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
