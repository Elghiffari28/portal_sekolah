@extends('layouts.admin')
@section('title','Prestasi')
@section('page-title','Prestasi')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <h6 class="mb-0 fw-bold"><i class="fas fa-trophy me-2 text-warning"></i>Daftar Prestasi</h6>
        <a href="{{ route('admin.prestasi.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Prestasi</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Judul</th><th>Nama Siswa</th><th>Kategori</th><th>Tingkat</th><th>Tahun</th><th>Status</th><th width="100">Aksi</th></tr></thead>
            <tbody>
                @forelse($achievements as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="font-size:13px;font-weight:600;">{{ Str::limit($item->title,50) }}</td>
                    <td style="font-size:12px;">{{ $item->student_name ?: '-' }}</td>
                    <td><span class="badge bg-info">{{ $item->category }}</span></td>
                    <td><span class="badge bg-warning text-dark">{{ $item->level }}</span></td>
                    <td style="font-size:13px;">{{ $item->year }}</td>
                    <td><span class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <a href="{{ route('admin.prestasi.edit',$item->id) }}" class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.prestasi.destroy',$item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data prestasi?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-action"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data prestasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $achievements->links() }}</div>
</div>
@endsection
