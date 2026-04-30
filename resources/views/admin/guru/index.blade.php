@extends('layouts.admin')
@section('title','Tenaga Pengajar')
@section('page-title','Tenaga Pengajar')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <h6 class="mb-0 fw-bold"><i class="fas fa-chalkboard-teacher me-2 text-primary"></i>Daftar Tenaga Pengajar</h6>
        <a href="{{ route('admin.guru.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Guru</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Foto</th><th>Nama</th><th>Jabatan</th><th>Pendidikan</th><th>Status</th><th width="100">Aksi</th></tr></thead>
            <tbody>
                @forelse($teachers as $t)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><img src="{{ $t->photo ? asset('storage/teachers/'.$t->photo) : 'https://placehold.co/50?text='.urlencode(substr($t->name,0,1)) }}"
                             style="width:45px;height:45px;object-fit:cover;border-radius:50%;border:2px solid #e0e0e0;"
                             onerror="this.src='https://placehold.co/45?text=G'"></td>
                    <td style="font-size:13px;font-weight:600;">{{ $t->name }}</td>
                    <td style="font-size:12px;">{{ $t->position }}</td>
                    <td style="font-size:12px;color:#666;">{{ $t->education ?: '-' }}</td>
                    <td><span class="badge {{ $t->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $t->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <a href="{{ route('admin.guru.edit',$t->id) }}" class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.guru.destroy',$t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data guru?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-action"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data guru.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $teachers->links() }}</div>
</div>
@endsection
