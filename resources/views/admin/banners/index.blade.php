@extends('layouts.admin')
@section('title','Banner')
@section('page-title','Manajemen Banner')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fas fa-images me-2"></i>Daftar Banner</h5>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Banner
        </a>
    </div>
    <div class="admin-card-body p-0">
        <table class="table table-admin mb-0">
            <thead>
                <tr><th>Gambar</th><th>Judul</th><th>Subtitle</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($banners as $banner)
                <tr>
                    <td>
                        @if($banner->image)
                            <img src="{{ asset('storage/'.$banner->image) }}" style="width:80px;height:50px;object-fit:cover;border-radius:8px;">
                        @else
                            <div style="width:80px;height:50px;background:#f0f0f0;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#ccc;font-size:.8rem;">No Image</div>
                        @endif
                    </td>
                    <td class="fw-600">{{ $banner->title }}</td>
                    <td class="text-muted">{{ $banner->subtitle ?? '-' }}</td>
                    <td>{{ $banner->order }}</td>
                    <td>
                        @if($banner->is_active)<span class="badge-active">Aktif</span>
                        @else<span class="badge-inactive">Nonaktif</span>@endif
                    </td>
                    <td>
                        <a href="{{ route('admin.banners.edit',$banner) }}" class="btn btn-warning btn-sm me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.banners.destroy',$banner) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus banner ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">
                    <i class="fas fa-images fa-2x mb-2 d-block"></i>Belum ada banner. <a href="{{ route('admin.banners.create') }}">Tambah sekarang</a>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
