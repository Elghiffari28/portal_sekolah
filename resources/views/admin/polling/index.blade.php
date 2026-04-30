@extends('layouts.admin')
@section('title','Polling')
@section('page-title','Polling')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <h6 class="mb-0 fw-bold"><i class="fas fa-poll me-2 text-primary"></i>Daftar Polling</h6>
        <a href="{{ route('admin.polling.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Buat Polling</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Pertanyaan</th><th>Pilihan</th><th>Total Suara</th><th>Status</th><th width="100">Aksi</th></tr></thead>
            <tbody>
                @forelse($pollings as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="font-size:13px;font-weight:600;">{{ $p->question }}</td>
                    <td style="font-size:12px;color:#666;">
                        @foreach($p->options as $opt)
                        <div>• {{ $opt->option }} <span class="text-muted">({{ $opt->votes }} suara)</span></div>
                        @endforeach
                    </td>
                    <td><span class="badge bg-info">{{ $p->options->sum('votes') }}</span></td>
                    <td><span class="badge {{ $p->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <a href="{{ route('admin.polling.edit',$p->id) }}" class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.polling.destroy',$p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus polling ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-action"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada polling.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $pollings->links() }}</div>
</div>
@endsection
