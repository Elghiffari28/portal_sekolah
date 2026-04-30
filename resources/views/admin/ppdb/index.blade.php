@extends('layouts.admin')
@section('title','Data PPDB')
@section('page-title','Data PPDB / SPMB')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h6 class="mb-0 fw-bold"><i class="fas fa-user-plus me-2 text-warning"></i>Data Pendaftar PPDB {{ setting('ppdb_year') }}</h6>
            <div class="d-flex gap-2">
                <span class="badge bg-warning text-dark">Pending: {{ \App\Models\PpdbRegistration::where('status','pending')->count() }}</span>
                <span class="badge bg-success">Diterima: {{ \App\Models\PpdbRegistration::where('status','diterima')->count() }}</span>
                <span class="badge bg-danger">Ditolak: {{ \App\Models\PpdbRegistration::where('status','ditolak')->count() }}</span>
            </div>
        </div>
    </div>
    <div class="card-body border-bottom">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama / email..." value="{{ request('search') }}" style="max-width:250px;">
            <select name="status" class="form-select form-select-sm" style="max-width:150px;">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
                <option value="diterima" {{ request('status')=='diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="ditolak" {{ request('status')=='ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <button class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>Cari</button>
            <a href="{{ route('admin.ppdb.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Nama Siswa</th><th>Tgl Lahir</th><th>L/P</th><th>No. HP Ortu</th><th>Tgl Daftar</th><th>Status</th><th width="80">Aksi</th></tr></thead>
            <tbody>
                @forelse($registrations as $r)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="font-size:13px;font-weight:600;">{{ $r->student_name }}</td>
                    <td style="font-size:12px;white-space:nowrap;">{{ \Carbon\Carbon::parse($r->birth_date)->format('d/m/Y') }}</td>
                    <td><span class="badge {{ $r->gender=='L' ? 'bg-primary' : 'bg-danger' }}">{{ $r->gender=='L' ? 'L' : 'P' }}</span></td>
                    <td style="font-size:12px;">{{ $r->phone }}</td>
                    <td style="font-size:11px;white-space:nowrap;">{{ $r->created_at->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge {{ $r->status=='diterima' ? 'bg-success' : ($r->status=='ditolak' ? 'bg-danger' : 'bg-warning text-dark') }}">
                            {{ ucfirst($r->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.ppdb.show',$r->id) }}" class="btn btn-info btn-action text-white"><i class="fas fa-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada pendaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $registrations->links() }}</div>
</div>
@endsection
