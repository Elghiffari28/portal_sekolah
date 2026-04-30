@extends('layouts.admin')
@section('title','Agenda')
@section('page-title','Agenda')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <h6 class="mb-0 fw-bold"><i class="fas fa-calendar-alt me-2 text-info"></i>Daftar Agenda</h6>
        <a href="{{ route('admin.agenda.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Agenda</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Judul</th><th>Tanggal</th><th>Lokasi</th><th>Status</th><th width="100">Aksi</th></tr></thead>
            <tbody>
                @forelse($agendas as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="font-size:13px;font-weight:600;">{{ Str::limit($item->title,60) }}</td>
                    <td style="font-size:12px;white-space:nowrap;">
                        <i class="fas fa-calendar text-primary me-1"></i>
                        {{ \Carbon\Carbon::parse($item->event_date)->translatedFormat('d F Y') }}
                        @if($item->event_time)<br><small class="text-muted"><i class="fas fa-clock me-1"></i>{{ $item->event_time }}</small>@endif
                    </td>
                    <td style="font-size:12px;color:#666;">{{ $item->location ?: '-' }}</td>
                    <td><span class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <a href="{{ route('admin.agenda.edit',$item->id) }}" class="btn btn-warning btn-action"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.agenda.destroy',$item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus agenda?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-action"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada agenda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $agendas->links() }}</div>
</div>
@endsection
