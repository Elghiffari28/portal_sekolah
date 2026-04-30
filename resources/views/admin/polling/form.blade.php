@extends('layouts.admin')
@section('title', isset($polling) ? 'Edit Polling' : 'Buat Polling')
@section('page-title', isset($polling) ? 'Edit Polling' : 'Buat Polling Baru')

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold">{{ isset($polling) ? 'Edit Polling' : 'Buat Polling Baru' }}</h6></div>
            <div class="card-body">
                <form action="{{ isset($polling) ? route('admin.polling.update',$polling->id) : route('admin.polling.store') }}"
                      method="POST">
                    @csrf
                    @if(isset($polling)) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Pertanyaan Polling <span class="text-danger">*</span></label>
                        <input type="text" name="question" class="form-control @error('question') is-invalid @enderror"
                               value="{{ old('question',$polling->question ?? '') }}" required>
                        @error('question')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    @if(!isset($polling))
                    <div class="mb-3">
                        <label class="form-label">Pilihan Jawaban <span class="text-danger">*</span></label>
                        <small class="text-muted d-block mb-2">Minimal 2 pilihan</small>
                        <div id="options-container">
                            @for($i=0; $i<4; $i++)
                            <div class="input-group mb-2">
                                <span class="input-group-text" style="font-size:12px;">{{ $i+1 }}</span>
                                <input type="text" name="options[]" class="form-control"
                                       placeholder="Pilihan {{ $i+1 }}" {{ $i < 2 ? 'required' : '' }}>
                            </div>
                            @endfor
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="addOption">
                            <i class="fas fa-plus me-1"></i>Tambah Pilihan
                        </button>
                    </div>
                    @else
                    <div class="mb-3">
                        <label class="form-label">Pilihan Saat Ini</label>
                        @foreach($polling->options as $opt)
                        <div class="input-group mb-2">
                            <span class="input-group-text" style="font-size:12px;">{{ $loop->iteration }}</span>
                            <input type="text" class="form-control" value="{{ $opt->option }}" disabled>
                            <span class="input-group-text text-muted" style="font-size:12px;">{{ $opt->votes }} suara</span>
                        </div>
                        @endforeach
                        <small class="text-muted">Pilihan tidak dapat diubah setelah ada suara masuk.</small>
                    </div>
                    @endif

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                   {{ old('is_active',$polling->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Aktifkan Polling (tampil di website)</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
                        <a href="{{ route('admin.polling.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let optionCount = 4;
document.getElementById('addOption')?.addEventListener('click', function() {
    optionCount++;
    const container = document.getElementById('options-container');
    const div = document.createElement('div');
    div.className = 'input-group mb-2';
    div.innerHTML = `<span class="input-group-text" style="font-size:12px;">${optionCount}</span>
                     <input type="text" name="options[]" class="form-control" placeholder="Pilihan ${optionCount}">
                     <button type="button" class="btn btn-outline-danger" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>`;
    container.appendChild(div);
});
</script>
@endpush
