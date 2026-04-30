@extends('layouts.admin')
@section('title','Pesan Kontak')
@section('page-title','Pesan Kontak')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h6 class="mb-0 fw-bold"><i class="fas fa-envelope me-2 text-danger"></i>Daftar Pesan Masuk</h6>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Subjek</th><th>Waktu</th><th>Status</th><th width="90">Aksi</th></tr></thead>
            <tbody>
                @forelse($messages as $msg)
                <tr class="{{ !$msg->is_read ? 'fw-semibold' : '' }}">
                    <td>{{ $loop->iteration }}</td>
                    <td style="font-size:13px;">
                        @if(!$msg->is_read)<span class="badge bg-danger me-1" style="font-size:9px;">Baru</span>@endif
                        {{ $msg->name }}
                    </td>
                    <td style="font-size:12px;color:#666;">{{ $msg->email }}</td>
                    <td style="font-size:13px;">{{ Str::limit($msg->subject, 45) }}</td>
                    <td style="font-size:11px;color:#888;white-space:nowrap;">{{ $msg->created_at->diffForHumans() }}</td>
                    <td>
                        <span class="badge {{ $msg->is_read ? 'bg-secondary' : 'bg-success' }}">
                            {{ $msg->is_read ? 'Dibaca' : 'Belum dibaca' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.pesan.show',$msg->id) }}" class="btn btn-info btn-action text-white"><i class="fas fa-eye"></i></a>
                        <form action="{{ route('admin.pesan.destroy',$msg->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-action"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pesan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $messages->links() }}</div>
</div>
@endsection
