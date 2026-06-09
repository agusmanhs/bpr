@extends('layouts.admin')
@section('title','Edit Berita')
@section('page-title','Edit Berita')
@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5>Edit: {{ Str::limit($news->title,40) }}</h5>
                <a href="{{ route('admin.news.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.news.update',$news) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Judul *</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title',$news->title) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ringkasan</label>
                        <textarea name="excerpt" class="form-control" rows="2">{{ old('excerpt',$news->excerpt) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Isi Berita *</label>
                        <textarea name="content" class="form-control" rows="12">{{ old('content',$news->content) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar Utama</label>
                        @if($news->image)<img src="{{ asset('storage/'.$news->image) }}" style="max-height:100px;border-radius:8px;display:block;margin-bottom:.5rem;">@endif
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti</small>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Kategori *</label>
                            <select name="category" class="form-select">
                                @foreach(['berita'=>'Berita','pengumuman'=>'Pengumuman','promo'=>'Promo','edukasi'=>'Edukasi'] as $v=>$l)
                                <option value="{{ $v }}" {{ old('category',$news->category)==$v?'selected':'' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Penulis</label>
                            <input type="text" name="author" class="form-control" value="{{ old('author',$news->author) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Tayang</label>
                            <input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at', $news->published_at?->format('Y-m-d\TH:i')) }}">
                        </div>
                    </div>
                    <div class="mt-3 form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_published" value="1" id="isPublished" {{ old('is_published',$news->is_published)?'checked':'' }}>
                        <label class="form-check-label" for="isPublished">Tayangkan</label>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2"><i class="fas fa-save me-1"></i> Update</button>
                        <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
