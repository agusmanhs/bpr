@extends('layouts.admin')
@section('title','Berita')
@section('page-title','Manajemen Berita')
@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fas fa-newspaper me-2"></i>Daftar Berita</h5>
        <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Tulis Berita</a>
    </div>
    <div class="admin-card-body p-0">
        <table class="table table-admin mb-0">
            <thead><tr><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($news as $article)
                <tr>
                    <td>
                        @if($article->image)
                            <img src="{{ asset('storage/'.$article->image) }}" style="width:60px;height:40px;object-fit:cover;border-radius:6px;">
                        @else
                            <div style="width:60px;height:40px;background:#f0f0f0;border-radius:6px;"></div>
                        @endif
                    </td>
                    <td class="fw-600" style="max-width:250px;">{{ Str::limit($article->title,50) }}</td>
                    <td><span class="badge bg-secondary">{{ ucfirst($article->category) }}</span></td>
                    <td>{{ $article->author }}</td>
                    <td>@if($article->is_published)<span class="badge-active">Tayang</span>@else<span class="badge-inactive">Draft</span>@endif</td>
                    <td style="font-size:.78rem;color:#888;">{{ $article->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.news.edit',$article) }}" class="btn btn-warning btn-sm me-1"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.news.destroy',$article) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus berita ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">Belum ada berita. <a href="{{ route('admin.news.create') }}">Tulis sekarang</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
