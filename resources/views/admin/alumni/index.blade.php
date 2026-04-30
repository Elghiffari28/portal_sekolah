@extends('layouts.admin')
@section('title','Alumni')
@section('page-title','Alumni')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <h6 class="mb-0 fw-bold"><i class="fas fa-user-graduate me-2 text-primary"></i>Data Alumni</h6>
        <a href="{{ route('admin.alumni.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Alumni</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Foto</th><th>Nama</th><th>Angkatan</th><th>Sekolah Lanjutan</th><th>Status</th><th width="100">Aksi</th></tr></thead>
            <tbody>
                @forelse($alumni as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <img src="{{ $item->photo ? asset('storage/alumni/'.$item->photo) : 'https://placehold.co/40?text='.urlencode(substr($item->name,0,1)) }}"
                             style="width:40px;height:40px;object-fit:cover;border-radius:50%;"
                             onerror="this.src='https://placehold.co/40?text=A'">
                    </td>
                    <td style="font-size:13px;font-weight:600;">{{ $item->name }}</td>
                    <td><span class="badge bg-primary">{{ $item->graduation_year }}</span></td>
                    <td style="font-size:12px;color:#666;">{{ $item->current_school ?: '-' }}</td>
                    <td><span class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <a href="{{ route('admin.alumni.edit',$item->id) }}" class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.alumni.destroy',$item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data alumni?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-action"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data alumni.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $alumni->links() }}</div>
</div>
@endsection
