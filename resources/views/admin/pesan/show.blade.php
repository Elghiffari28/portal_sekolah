@extends('layouts.admin')
@section('title','Detail Pesan')
@section('page-title','Detail Pesan')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center bg-white">
                <h6 class="mb-0 fw-bold"><i class="fas fa-envelope-open me-2 text-info"></i>Detail Pesan</h6>
                <a href="{{ route('admin.pesan.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <div class="card-body">
                <table class="table table-bordered" style="font-size:13px;">
                    <tr>
                        <th width="130" class="bg-light">Nama Pengirim</th>
                        <td>{{ $message->name }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Email</th>
                        <td><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Subjek</th>
                        <td>{{ $message->subject }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Waktu Masuk</th>
                        <td>{{ $message->created_at->translatedFormat('d F Y, H:i') }} WIB</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Isi Pesan</th>
                        <td style="line-height:1.8;white-space:pre-wrap;">{{ $message->message }}</td>
                    </tr>
                </table>
                <div class="mt-3 d-flex gap-2">
                    <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-reply me-1"></i>Balas via Email
                    </a>
                    <form action="{{ route('admin.pesan.destroy',$message->id) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm"><i class="fas fa-trash me-1"></i>Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
