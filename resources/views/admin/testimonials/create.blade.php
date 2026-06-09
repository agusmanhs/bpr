@extends('layouts.admin')
@section('title','Tambah Testimoni')
@section('page-title','Tambah Testimoni')
@section('content')
<div class="row"><div class="col-lg-6">
<div class="admin-card">
    <div class="admin-card-header">
        <h5>Form Testimoni</h5>
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="admin-card-body">
        <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Nama *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Nama nasabah">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Posisi/Jabatan</label>
                    <input type="text" name="position" class="form-control" value="{{ old('position') }}" placeholder="Pengusaha">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Perusahaan/Usaha</label>
                    <input type="text" name="company" class="form-control" value="{{ old('company') }}" placeholder="CV. Maju Jaya">
                </div>
                <div class="col-12">
                    <label class="form-label">Testimoni *</label>
                    <textarea name="content" class="form-control" rows="4" placeholder="Ulasan dari nasabah...">{{ old('content') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Rating</label>
                    <select name="rating" class="form-select">
                        @for($i=5;$i>=1;$i--)
                        <option value="{{ $i }}" {{ old('rating',5)==$i?'selected':'' }}>{{ $i }} Bintang</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Urutan</label>
                    <input type="number" name="order" class="form-control" value="{{ old('order',0) }}" min="0">
                </div>
                <div class="col-12">
                    <label class="form-label">Foto Profil</label>
                    <input type="file" name="avatar" class="form-control" accept="image/*">
                    <small class="text-muted">Opsional, maks 1MB</small>
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" {{ old('is_active',true)?'checked':'' }}>
                        <label class="form-check-label" for="isActive">Aktif</label>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2"><i class="fas fa-save me-1"></i> Simpan</button>
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
