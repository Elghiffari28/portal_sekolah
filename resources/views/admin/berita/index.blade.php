@extends('layouts.admin')
@section('title', 'Manajemen Berita')
@section('page-title', 'Manajemen Berita')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center" style="background:#fff;">
        <h6 class="mb-0 fw-bold"><i class="fas fa-newspaper me-2 text-primary"></i>Daftar Berita</h6>
        <a href="{{ route('admin.berita.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Berita</a>
    </div>
    <div class="card-body">
        <!-- Search -->
        <form method="GET" class="mb-3">
            <div class="input-group" style="max-width:350px;">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari berita..." value="{{ request('search') }}">
                <button class="btn btn-outline-secondary btn-sm" type="submit"><i class="fas fa-search"></i></button>
            </div>
        </form>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th width="50">#</th>
                    <th width="80">Gambar</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($news as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <img src="{{ $item->image ? asset('storage/news/'.$item->image) : 'https://placehold.co/60x40?text=No+Img' }}"
                            style="width:60px;height:40px;object-fit:cover;border-radius:4px;">
                    </td>
                    <td>
                        <strong style="font-size:13px;">{{ Str::limit($item->title, 60) }}</strong>
                        <br><small class="text-muted">{{ Str::limit($item->excerpt, 50) }}</small>
                    </td>
                    <td style="white-space:nowrap;font-size:12px;">
                        {{ $item->published_at ? \Carbon\Carbon::parse($item->published_at)->format('d M Y') : '-' }}
                    </td>
                    <td>
                        <span class="badge {{ $item->is_published ? 'bg-success' : 'bg-secondary' }}">
                            {{ $item->is_published ? 'Dipublikasikan' : 'Draft' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.berita.edit', $item->id) }}" class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.berita.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus berita ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-action"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada berita</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $news->links() }}
    </div>
</div>
@endsection
