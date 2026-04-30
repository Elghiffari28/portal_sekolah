@extends('layouts.admin')
@section('title','Banner / Slider')
@section('page-title','Banner / Slider')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <h6 class="mb-0 fw-bold"><i class="fas fa-images me-2 text-primary"></i>Daftar Banner</h6>
        <a href="{{ route('admin.banner.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Banner</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Preview</th><th>Judul</th><th>Link</th><th>Urutan</th><th>Status</th><th width="100">Aksi</th></tr></thead>
            <tbody>
                @forelse($banners as $b)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><img src="{{ asset('storage/banners/'.$b->image) }}" style="height:45px;width:90px;object-fit:cover;border-radius:4px;" onerror="this.src='https://placehold.co/90x45?text=No'"></td>
                    <td style="font-size:13px;font-weight:600;">{{ Str::limit($b->title,50) }}</td>
                    <td style="font-size:12px;color:#888;">{{ $b->link ?: '-' }}</td>
                    <td>{{ $b->sort_order }}</td>
                    <td><span class="badge {{ $b->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $b->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <a href="{{ route('admin.banner.edit',$b->id) }}" class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.banner.destroy',$b->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus banner?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-action"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada banner.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
