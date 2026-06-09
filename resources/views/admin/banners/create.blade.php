@extends('layouts.admin')
@section('title','Tambah Banner')
@section('page-title','Tambah Banner')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5>Form Tambah Banner</h5>
                <a href="{{ route('admin.banners.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Judul *</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}" placeholder="Judul banner">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subtitle</label>
                        <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle') }}" placeholder="Subtitle banner">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi singkat">{{ old('description') }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Teks Tombol</label>
                            <input type="text" name="button_text" class="form-control" value="{{ old('button_text') }}" placeholder="cth: Lihat Produk">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Link Tombol</label>
                            <input type="text" name="button_url" class="form-control" value="{{ old('button_url') }}" placeholder="#produk">
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label">Gambar Banner</label>
                        <input type="file" name="image" class="form-control" accept="image/*" id="imgInput">
                        <div class="mt-2"><img id="imgPreview" src="" style="max-height:150px;border-radius:8px;display:none;"></div>
                        <small class="text-muted">Ukuran ideal: 1920x800px, maks 2MB</small>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Urutan</label>
                            <input type="number" name="order" class="form-control" value="{{ old('order',0) }}" min="0">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive"
                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActive">Aktif</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2"><i class="fas fa-save me-1"></i> Simpan</button>
                        <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary">Batal</a>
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
    const preview = document.getElementById('imgPreview');
    if (this.files[0]) {
        preview.src = URL.createObjectURL(this.files[0]);
        preview.style.display = 'block';
    }
});
</script>
@endsection
