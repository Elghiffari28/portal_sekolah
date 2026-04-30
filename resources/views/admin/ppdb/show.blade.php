@extends('layouts.admin')
@section('title','Detail Pendaftar')
@section('page-title','Detail Pendaftar PPDB')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center bg-white">
                <h6 class="mb-0 fw-bold"><i class="fas fa-user me-2 text-primary"></i>Data Calon Siswa</h6>
                <a href="{{ route('admin.ppdb.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-sm" style="font-size:13px;">
                    <tr><th width="160" class="bg-light">Nama Lengkap</th><td>{{ $registration->student_name }}</td></tr>
                    <tr><th class="bg-light">Tempat Lahir</th><td>{{ $registration->birth_place }}</td></tr>
                    <tr><th class="bg-light">Tanggal Lahir</th><td>{{ \Carbon\Carbon::parse($registration->birth_date)->translatedFormat('d F Y') }}</td></tr>
                    <tr><th class="bg-light">Jenis Kelamin</th><td>{{ $registration->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                    <tr><th class="bg-light">Asal Sekolah</th><td>{{ $registration->previous_school ?: '-' }}</td></tr>
                    <tr><th class="bg-light">Nama Ayah</th><td>{{ $registration->father_name }}</td></tr>
                    <tr><th class="bg-light">Nama Ibu</th><td>{{ $registration->mother_name }}</td></tr>
                    <tr><th class="bg-light">No. HP</th><td>{{ $registration->phone }}</td></tr>
                    <tr><th class="bg-light">Email</th><td>{{ $registration->email }}</td></tr>
                    <tr><th class="bg-light">Alamat</th><td>{{ $registration->address }}</td></tr>
                    <tr><th class="bg-light">Tgl. Daftar</th><td>{{ $registration->created_at->translatedFormat('d F Y, H:i') }}</td></tr>
                    <tr>
                        <th class="bg-light">Status</th>
                        <td>
                            <span class="badge {{ $registration->status=='diterima' ? 'bg-success' : ($registration->status=='ditolak' ? 'bg-danger' : 'bg-warning text-dark') }} fs-6">
                                {{ ucfirst($registration->status) }}
                            </span>
                        </td>
                    </tr>
                    @if($registration->notes)
                    <tr><th class="bg-light">Catatan</th><td>{{ $registration->notes }}</td></tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold"><i class="fas fa-edit me-2 text-warning"></i>Update Status</h6></div>
            <div class="card-body">
                <form action="{{ route('admin.ppdb.status', $registration->id) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Pendaftaran</label>
                        <select name="status" class="form-select">
                            <option value="pending" {{ $registration->status=='pending' ? 'selected' : '' }}>⏳ Pending</option>
                            <option value="diterima" {{ $registration->status=='diterima' ? 'selected' : '' }}>✅ Diterima</option>
                            <option value="ditolak" {{ $registration->status=='ditolak' ? 'selected' : '' }}>❌ Ditolak</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Tambahkan catatan untuk pendaftar...">{{ $registration->notes }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save me-1"></i>Update Status</button>
                </form>
                <hr>
                <form action="{{ route('admin.ppdb.destroy', $registration->id) }}" method="POST" onsubmit="return confirm('Hapus data ini secara permanen?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100 btn-sm"><i class="fas fa-trash me-1"></i>Hapus Data</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
