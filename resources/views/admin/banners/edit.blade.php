@extends('layouts.admin')
@section('title','Edit Banner')
@section('page-title','Edit Banner')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5>Edit Banner: {{ $banner->title }}</h5>
                <a href="{{ route('admin.banners.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.banners.update',$banner) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Judul *</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title',$banner->title) }}">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subtitle</label>
                        <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle',$banner->subtitle) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description',$banner->description) }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Teks Tombol</label>
                            <input type="text" name="button_text" class="form-control" value="{{ old('button_text',$banner->button_text) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Link Tombol</label>
                            <input type="text" name="button_url" class="form-control" value="{{ old('button_url',$banner->button_url) }}">
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label">Gambar Banner</label>
                        @if($banner->image)
                        <div class="mb-2"><img src="{{ asset('storage/'.$banner->image) }}" style="max-height:150px;border-radius:8px;" id="imgPreview"></div>
                        @else
                        <div><img id="imgPreview" src="" style="max-height:150px;border-radius:8px;display:none;"></div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/*" id="imgInput">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Urutan</label>
                            <input type="number" name="order" class="form-control" value="{{ old('order',$banner->order) }}" min="0">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive"
                                       {{ old('is_active',$banner->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActive">Aktif</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2"><i class="fas fa-save me-1"></i> Update</button>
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
    if (this.files[0]) { preview.src = URL.createObjectURL(this.files[0]); preview.style.display = 'block'; }
});
</script>
@endsection
