{{-- resources/views/frontend/partials/sidebar.blade.php --}}

{{-- Latest News Widget --}}
<div class="sidebar-widget">
    <h5 class="widget-title">Info Terbaru</h5>
    <div class="widget-body p-0">
        @foreach($latestNews ?? [] as $item)
        <div class="sidebar-news-item">
            <img src="{{ $item->image ? asset('storage/news/'.$item->image) : 'https://placehold.co/60x55?text=SDK' }}"
                alt="{{ $item->title }}"
                onerror="this.src='https://placehold.co/60x55?text=SDK'">
            <div>
                <h6><a href="{{ route('berita.show', $item->slug) }}">{{ Str::limit($item->title, 55) }}</a></h6>
                <small><i class="fas fa-calendar-alt me-1"></i>{{ \Carbon\Carbon::parse($item->published_at)->translatedFormat('d M Y') }}</small>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- Contact Widget --}}
<div class="sidebar-widget">
    <h5 class="widget-title">Hubungi Kami</h5>
    <div class="widget-body">
        <p class="mb-2" style="font-size:13px;font-weight:600;">{{ setting('site_name') }}</p>
        <ul class="list-unstyled mb-0" style="font-size:13px;">
            <li class="mb-1"><i class="fas fa-map-marker-alt me-2 text-danger"></i>{{ setting('address') }}</li>
            <li class="mb-1"><i class="fas fa-phone me-2 text-primary"></i>
                <a href="tel:{{ setting('phone') }}" class="text-dark text-decoration-none">{{ setting('phone') }}</a>
            </li>
            <li class="mb-1"><i class="fas fa-mobile-alt me-2 text-primary"></i>
                <a href="tel:{{ setting('mobile') }}" class="text-dark text-decoration-none">{{ setting('mobile') }}</a>
            </li>
            <li class="mb-1"><i class="fab fa-whatsapp me-2 text-success"></i>
                <a href="https://wa.me/{{ setting('whatsapp') }}" target="_blank" class="text-dark text-decoration-none">{{ setting('mobile') }}</a>
            </li>
            <li><i class="fas fa-envelope me-2 text-warning"></i>
                <a href="mailto:{{ setting('email') }}" class="text-dark text-decoration-none">{{ setting('email') }}</a>
            </li>
        </ul>
    </div>
</div>

{{-- Agenda Widget --}}
<div class="sidebar-widget">
    <h5 class="widget-title">Agenda</h5>
    <div class="widget-body p-0">
        @foreach($agendas ?? [] as $agenda)
        <div style="padding:10px 15px;border-bottom:1px solid #eee;">
            <a href="{{ route('agenda.show', $agenda->slug) }}" style="font-size:13px;color:#333;text-decoration:none;font-weight:600;display:block;margin-bottom:3px;">
                {{ Str::limit($agenda->title, 60) }}
            </a>
            <small class="text-danger"><i class="fas fa-calendar me-1"></i>{{ \Carbon\Carbon::parse($agenda->event_date)->translatedFormat('d F Y') }}</small>
        </div>
        @endforeach
    </div>
</div>

{{-- Gallery Sidebar --}}
<div class="sidebar-widget">
    <h5 class="widget-title">Galeri Foto</h5>
    <div class="widget-body">
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:5px;">
            @foreach(\App\Models\Gallery::where('is_active',true)->take(6)->get() as $g)
            <a href="{{ asset('storage/galleries/'.$g->image) }}" data-fancybox="sidebar-gallery">
                <img src="{{ asset('storage/galleries/'.$g->image) }}" alt="{{ $g->title }}"
                    style="width:100%;height:60px;object-fit:cover;border-radius:3px;"
                    onerror="this.src='https://placehold.co/80x60?text=SDK'">
            </a>
            @endforeach
        </div>
    </div>
</div>

{{-- Visitor Stats --}}
<div class="sidebar-widget">
    <h5 class="widget-title">Statistik Kunjungan</h5>
    <div class="widget-body p-0">
        @php
            $today = \App\Models\VisitorStat::where('date', today()->toDateString())->first();
            $total = \App\Models\VisitorStat::sum('visitors');
            $totalHits = \App\Models\VisitorStat::sum('hits');
        @endphp
        <table class="table table-sm mb-0" style="font-size:12px;">
            <tr><td>Pengunjung Online</td><td>:</td><td><strong>{{ rand(1,10) }}</strong></td></tr>
            <tr><td>Hits Hari Ini</td><td>:</td><td><strong>{{ $today->hits ?? 0 }}</strong></td></tr>
            <tr><td>Total Hits</td><td>:</td><td><strong>{{ number_format($totalHits) }}</strong></td></tr>
            <tr><td>Pengunjung Hari Ini</td><td>:</td><td><strong>{{ $today->visitors ?? 0 }}</strong></td></tr>
            <tr><td>Total Pengunjung</td><td>:</td><td><strong>{{ number_format($total) }}</strong></td></tr>
        </table>
    </div>
</div>

{{-- Polling Widget --}}
@php $polling = \App\Models\Polling::where('is_active',true)->with('options')->latest()->first(); @endphp
@if($polling)
<div class="sidebar-widget">
    <h5 class="widget-title">Jajak Pendapat</h5>
    <div class="widget-body">
        <p style="font-size:13px;font-weight:600;margin-bottom:10px;">{{ $polling->question }}</p>
        <form action="{{ route('polling.vote') }}" method="POST">
            @csrf
            @foreach($polling->options as $opt)
            <div class="form-check mb-1">
                <input class="form-check-input" type="radio" name="option_id" id="opt{{ $opt->id }}" value="{{ $opt->id }}" required>
                <label class="form-check-label" for="opt{{ $opt->id }}" style="font-size:13px;">{{ $opt->option }}</label>
            </div>
            @endforeach
            <button type="submit" class="btn btn-primary btn-sm mt-2 w-100">Vote</button>
        </form>
        <div class="mt-2">
            <a href="{{ route('polling') }}" style="font-size:12px;color:#0056b3;"><strong>Hasil Poling »</strong></a>
        </div>
    </div>
</div>
@endif
