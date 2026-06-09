@extends('layouts.admin')
@section('title','Galeri')
@section('page-title','Manajemen Galeri')
@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fas fa-photo-video me-2"></i>Galeri Foto</h5>
        <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Tambah Foto</a>
    </div>
    <div class="admin-card-body">
        @if($galleries->count())
        <div class="row g-3">
            @foreach($galleries as $photo)
            <div class="col-6 col-md-3">
                <div style="position:relative;border-radius:10px;overflow:hidden;">
                    <img src="{{ asset('storage/'.$photo->image) }}" style="width:100%;aspect-ratio:1;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:rgba(0,0,0,.5);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.5rem;opacity:0;transition:.2s;" onmouseenter="this.style.opacity=1" onmouseleave="this.style.opacity=0">
                        <a href="{{ route('admin.gallery.edit',$photo) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit me-1"></i>Edit</a>
                        <form action="{{ route('admin.gallery.destroy',$photo) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash me-1"></i>Hapus</button>
                        </form>
                    </div>
                </div>
                <div style="font-size:.8rem;font-weight:600;margin-top:.4rem;">{{ Str::limit($photo->title,25) }}</div>
                <div>@if($photo->is_active)<span class="badge-active">Aktif</span>@else<span class="badge-inactive">Nonaktif</span>@endif</div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-5 text-muted">
            <i class="fas fa-images fa-3x mb-3 d-block" style="color:#ddd;"></i>
            Belum ada foto galeri. <a href="{{ route('admin.gallery.create') }}">Tambah sekarang</a>
        </div>
        @endif
    </div>
</div>
@endsection
