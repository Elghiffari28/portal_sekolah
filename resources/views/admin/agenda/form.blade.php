@extends('layouts.admin')
@section('title', isset($agenda) ? 'Edit Agenda' : 'Tambah Agenda')
@section('page-title', isset($agenda) ? 'Edit Agenda' : 'Tambah Agenda')

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold">{{ isset($agenda) ? 'Edit Agenda' : 'Tambah Agenda Baru' }}</h6></div>
            <div class="card-body">
                <form action="{{ isset($agenda) ? route('admin.agenda.update',$agenda->id) : route('admin.agenda.store') }}"
                      method="POST">
                    @csrf
                    @if(isset($agenda)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Judul Agenda <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title',$agenda->title ?? '') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description',$agenda->description ?? '') }}</textarea>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="event_date" class="form-control @error('event_date') is-invalid @enderror"
                                   value="{{ old('event_date', isset($agenda) ? \Carbon\Carbon::parse($agenda->event_date)->format('Y-m-d') : '') }}" required>
                            @error('event_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Waktu</label>
                            <input type="time" name="event_time" class="form-control" value="{{ old('event_time',$agenda->event_time ?? '') }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lokasi</label>
                        <input type="text" name="location" class="form-control" value="{{ old('location',$agenda->location ?? '') }}" placeholder="Nama tempat/gedung">
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                   {{ old('is_active',$agenda->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Aktifkan Agenda</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
                        <a href="{{ route('admin.agenda.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
