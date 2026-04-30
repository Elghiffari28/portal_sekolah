@extends('layouts.admin')
@section('title','Halaman Statis')
@section('page-title','Halaman Statis')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <h6 class="mb-0 fw-bold"><i class="fas fa-file-alt me-2 text-secondary"></i>Daftar Halaman</h6>
        <a href="{{ route('admin.halaman.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Halaman</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Judul</th><th>Slug</th><th>Urutan</th><th>Status</th><th width="100">Aksi</th></tr></thead>
            <tbody>
                @forelse($pages as $page)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="font-size:13px;font-weight:600;">{{ $page->title }}</td>
                    <td><code style="font-size:11px;">{{ $page->slug }}</code></td>
                    <td>{{ $page->sort_order }}</td>
                    <td><span class="badge {{ $page->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $page->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <a href="{{ route('admin.halaman.edit',$page->id) }}" class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.halaman.destroy',$page->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus halaman ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-action"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada halaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
