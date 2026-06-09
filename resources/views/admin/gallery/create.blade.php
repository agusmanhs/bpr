@extends('layouts.admin')
@section('title','Tambah Foto')
@section('page-title','Tambah Foto Galeri')
@section('content')
<div class="row"><div class="col-lg-6">
<div class="admin-card">
    <div class="admin-card-header">
        <h5>Form Galeri</h5>
        <a href="{{ route('admin.gallery.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="admin-card-body">
        <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Judul *</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="category" class="form-control" value="{{ old('category','umum') }}" placeholder="umum, kegiatan, kantor">
            </div>
            <div class="mb-3">
                <label class="form-label">Foto *</label>
                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*" id="imgInput" required>
                <div class="mt-2"><img id="imgPreview" src="" style="max-height:150px;border-radius:8px;display:none;"></div>
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Urutan</label>
                    <input type="number" name="order" class="form-control" value="{{ old('order',0) }}" min="0">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" {{ old('is_active',true)?'checked':'' }}>
                        <label class="form-check-label" for="isActive">Aktif</label>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2"><i class="fas fa-save me-1"></i> Simpan</button>
                <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
@section('scripts')
<script>
document.getElementById('imgInput').addEventListener('change', function() {
    const p = document.getElementById('imgPreview');
    if (this.files[0]) { p.src = URL.createObjectURL(this.files[0]); p.style.display='block'; }
});
</script>
@endsection
