@extends('layouts.admin')
@section('title','Download')
@section('page-title','Download')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <h6 class="mb-0 fw-bold"><i class="fas fa-download me-2 text-info"></i>Daftar File Download</h6>
        <a href="{{ route('admin.download.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Upload File</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Judul</th><th>Kategori</th><th>Unduhan</th><th>Status</th><th width="100">Aksi</th></tr></thead>
            <tbody>
                @forelse($downloads as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-file-alt fa-lg text-primary"></i>
                            <div>
                                <div style="font-size:13px;font-weight:600;">{{ $item->title }}</div>
                                <small class="text-muted">{{ $item->file }}</small>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge bg-secondary">{{ $item->category ?: 'Umum' }}</span></td>
                    <td style="font-size:13px;">{{ $item->download_count }}x</td>
                    <td><span class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <a href="{{ route('admin.download.edit',$item->id) }}" class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.download.destroy',$item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus file ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-action"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada file download.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $downloads->links() }}</div>
</div>
@endsection
