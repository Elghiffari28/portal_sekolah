@extends('layouts.frontend')
@section('title', 'FAQ - ' . setting('site_name'))

@section('content')
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>FAQ</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">FAQ</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <h4 class="mb-4" style="font-weight:700;color:var(--primary-dark);">Pertanyaan yang Sering Diajukan</h4>
                <div class="accordion" id="faqAccordion">
                    @php
                    $faqs = [
                        ['q'=>'Bagaimana cara mendaftar di SMPN 1 Sumber?','a'=>'Pendaftaran dapat dilakukan secara online melalui halaman SPMB di website ini atau langsung datang ke sekolah di Jl. Kromong No. 1 Cirebon pada hari kerja pukul 07.00–14.00 WIB.'],
                        ['q'=>'Berapa usia minimal untuk mendaftar?','a'=>'Calon siswa harus berusia minimal 6 tahun per Juli tahun ajaran baru. Batas usia ini sesuai dengan ketentuan dari Kementerian Pendidikan dan Kebudayaan.'],
                        ['q'=>'Apa saja dokumen yang diperlukan untuk pendaftaran?','a'=>'Dokumen yang diperlukan meliputi: Fotokopi Akta Kelahiran, Fotokopi Kartu Keluarga, Pas foto berwarna 3x4 (2 lembar), dan Surat Keterangan dari TK/PAUD (jika ada).'],
                        ['q'=>'Apakah ada tes masuk untuk calon siswa baru?','a'=>'Calon siswa akan melalui proses observasi/assessment untuk mengetahui kesiapan belajar, bukan tes akademik formal. Hal ini dilakukan untuk membantu sekolah dalam memberikan pendampingan yang tepat.'],
                        ['q'=>'Apa saja kegiatan ekstrakurikuler yang tersedia?','a'=>'SMPN 1 Sumber menyediakan berbagai ekstrakurikuler seperti Pramuka, Paduan Suara, Futsal, Basket, Renang, Tari, Melukis, Bahasa Inggris, dan Sains Club.'],
                        ['q'=>'Bagaimana jam operasional sekolah?','a'=>'Senin–Kamis: 07.00–14.00 WIB, Jumat: 07.00–11.30 WIB, Sabtu: 07.00–12.00 WIB. Untuk kegiatan ekstrakurikuler dapat berlangsung hingga sore hari.'],
                        ['q'=>'Apakah sekolah menyediakan layanan antar jemput?','a'=>'Saat ini sekolah belum menyediakan layanan antar jemput resmi. Namun, kami memiliki area parkir yang luas dan area tunggu yang nyaman bagi orang tua.'],
                        ['q'=>'Bagaimana cara menghubungi sekolah?','a'=>'Anda dapat menghubungi kami melalui telepon (0231) 3006000. Kami siap melayani pada hari kerja pukul 07.00–14.00 WIB.'],
                    ];
                    @endphp
                    @foreach($faqs as $i => $faq)
                    <div class="accordion-item border mb-2 rounded shadow-sm">
                        <h2 class="accordion-header" id="faq{{ $i }}">
                            <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }} fw-semibold" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapse{{ $i }}" style="font-size:14px;">
                                <i class="fas fa-question-circle me-2 text-primary"></i>{{ $faq['q'] }}
                            </button>
                        </h2>
                        <div id="collapse{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="font-size:14px;color:#555;line-height:1.8;">
                                <i class="fas fa-check-circle me-2 text-success"></i>{{ $faq['a'] }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="card border-0 shadow-sm mt-4" style="background:linear-gradient(135deg,var(--primary-dark),var(--primary));color:#fff;">
                    <div class="card-body p-4 text-center">
                        <h5 class="mb-2">Masih punya pertanyaan?</h5>
                        <p class="mb-3" style="font-size:13px;opacity:.9;">Hubungi kami langsung, kami siap membantu Anda.</p>
                        <a href="{{ route('kontak') }}" class="btn btn-light btn-sm me-2"><i class="fas fa-envelope me-1"></i>Kirim Pesan</a>
                        <a href="https://wa.me/{{ setting('whatsapp') }}" target="_blank" class="btn btn-success btn-sm"><i class="fab fa-whatsapp me-1"></i>WhatsApp</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">@include('frontend.partials.sidebar')</div>
        </div>
    </div>
</section>
@endsection
