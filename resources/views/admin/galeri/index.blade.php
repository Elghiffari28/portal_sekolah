@extends('layouts.admin')
@section('title','Galeri Foto')
@section('page-title','Galeri Foto')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <h6 class="mb-0 fw-bold"><i class="fas fa-images me-2 text-success"></i>Daftar Galeri Foto</h6>
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Upload Foto</a>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @forelse($galleries as $item)
            <div class="col-lg-2 col-md-3 col-4">
                <div class="card border shadow-sm h-100">
                    <img src="{{ asset('storage/galleries/'.$item->image) }}" class="card-img-top"
                         style="height:100px;object-fit:cover;"
                         onerror="this.src='https://placehold.co/200x100?text=No+Img'" alt="{{ $item->title }}">
                    <div class="card-body p-2">
                        <p class="mb-1" style="font-size:11px;font-weight:600;line-height:1.3;">{{ Str::limit($item->title,35) }}</p>
                        @if($item->category)<span class="badge bg-secondary" style="font-size:9px;">{{ $item->category }}</span>@endif
                        <div class="d-flex gap-1 mt-2">
                            <a href="{{ route('admin.galeri.edit',$item->id) }}" class="btn btn-warning btn-action flex-fill" style="font-size:11px;padding:3px;"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.galeri.destroy',$item->id) }}" method="POST" class="flex-fill" onsubmit="return confirm('Hapus foto ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-action w-100" style="font-size:11px;padding:3px;"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12"><div class="alert alert-info mb-0">Belum ada foto. Silakan upload foto pertama.</div></div>
            @endforelse
        </div>
        <div class="mt-4">{{ $galleries->links() }}</div>
    </div>
</div>
@endsection
