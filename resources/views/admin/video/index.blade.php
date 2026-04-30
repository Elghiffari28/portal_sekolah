@extends('layouts.admin')
@section('title','Galeri Video')
@section('page-title','Galeri Video')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <h6 class="mb-0 fw-bold"><i class="fas fa-video me-2 text-danger"></i>Daftar Video</h6>
        <a href="{{ route('admin.video.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Video</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Thumbnail</th><th>Judul</th><th>YouTube URL</th><th>Urutan</th><th>Status</th><th width="100">Aksi</th></tr></thead>
            <tbody>
                @forelse($videos as $v)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($v->youtube_id)
                        <img src="https://img.youtube.com/vi/{{ $v->youtube_id }}/default.jpg"
                             style="width:80px;height:45px;object-fit:cover;border-radius:4px;">
                        @else
                        <div style="width:80px;height:45px;background:#eee;border-radius:4px;display:flex;align-items:center;justify-content:center;">
                            <i class="fab fa-youtube text-danger"></i>
                        </div>
                        @endif
                    </td>
                    <td style="font-size:13px;font-weight:600;">{{ Str::limit($v->title,50) }}</td>
                    <td style="font-size:11px;color:#666;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        <a href="{{ $v->youtube_url }}" target="_blank">{{ Str::limit($v->youtube_url,35) }}</a>
                    </td>
                    <td>{{ $v->sort_order }}</td>
                    <td><span class="badge {{ $v->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $v->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <a href="{{ route('admin.video.edit',$v->id) }}" class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.video.destroy',$v->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus video ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-action"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada video.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $videos->links() }}</div>
</div>
@endsection
