@extends('layouts.admin')
@section('title','Tulis Berita')
@section('page-title','Tulis Berita')
@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5>Form Berita</h5>
                <a href="{{ route('admin.news.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Judul Berita *</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="Judul artikel berita">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ringkasan</label>
                        <textarea name="excerpt" class="form-control" rows="2" placeholder="Ringkasan singkat artikel...">{{ old('excerpt') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Isi Berita *</label>
                        <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror" rows="12">{{ old('content') }}</textarea>
                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar Utama</label>
                        <input type="file" name="image" class="form-control" accept="image/*" id="imgInput">
                        <div class="mt-2"><img id="imgPreview" src="" style="max-height:150px;border-radius:8px;display:none;"></div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Kategori *</label>
                            <select name="category" class="form-select">
                                @foreach(['berita'=>'Berita','pengumuman'=>'Pengumuman','promo'=>'Promo','edukasi'=>'Edukasi'] as $v=>$l)
                                <option value="{{ $v }}" {{ old('category')==$v?'selected':'' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Penulis</label>
                            <input type="text" name="author" class="form-control" value="{{ old('author', auth('admin')->user()->name) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Tayang</label>
                            <input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}">
                        </div>
                    </div>
                    <div class="mt-3 form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_published" value="1" id="isPublished" {{ old('is_published')?'checked':'' }}>
                        <label class="form-check-label" for="isPublished">Tayangkan sekarang</label>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2"><i class="fas fa-save me-1"></i> Simpan</button>
                        <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
document.getElementById('imgInput').addEventListener('change', function() {
    const p = document.getElementById('imgPreview');
    if (this.files[0]) { p.src = URL.createObjectURL(this.files[0]); p.style.display='block'; }
});
</script>
@endsection
