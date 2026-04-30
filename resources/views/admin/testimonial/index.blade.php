@extends('layouts.admin')
@section('title','Testimonial')
@section('page-title','Testimonial')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <h6 class="mb-0 fw-bold"><i class="fas fa-quote-right me-2 text-primary"></i>Daftar Testimonial</h6>
        <a href="{{ route('admin.testimonial.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Foto</th><th>Nama</th><th>Jabatan</th><th>Rating</th><th>Status</th><th width="100">Aksi</th></tr></thead>
            <tbody>
                @forelse($testimonials as $t)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <img src="{{ $t->photo ? asset('storage/testimonials/'.$t->photo) : 'https://placehold.co/40?text='.urlencode(substr($t->name,0,1)) }}"
                             style="width:40px;height:40px;object-fit:cover;border-radius:50%;"
                             onerror="this.src='https://placehold.co/40?text=T'">
                    </td>
                    <td style="font-size:13px;font-weight:600;">{{ $t->name }}</td>
                    <td style="font-size:12px;color:#666;">{{ $t->title ?: '-' }}</td>
                    <td>
                        @for($i=1;$i<=5;$i++)
                        <i class="fas fa-star" style="font-size:11px;color:{{ $i<=$t->rating ? '#f39c12' : '#ddd' }};"></i>
                        @endfor
                    </td>
                    <td><span class="badge {{ $t->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $t->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <a href="{{ route('admin.testimonial.edit',$t->id) }}" class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.testimonial.destroy',$t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus testimonial?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-action"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada testimonial.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $testimonials->links() }}</div>
</div>
@endsection
