@extends('layouts.admin')
@section('title','Tambah Produk')
@section('page-title','Tambah Produk')
@section('content')
<div class="row"><div class="col-lg-8">
<div class="admin-card">
    <div class="admin-card-header">
        <h5>Form Tambah Produk</h5>
        <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="admin-card-body">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Produk *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori *</label>
                <select name="category" class="form-select @error('category') is-invalid @enderror">
                    <option value="">Pilih Kategori</option>
                    @foreach(['tabungan'=>'Tabungan','deposito'=>'Deposito','kredit'=>'Kredit'] as $v=>$l)
                    <option value="{{ $v }}" {{ old('category')==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
                @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Fitur-fitur <small class="text-muted">(satu per baris)</small></label>
                <textarea name="features" class="form-control" rows="5" placeholder="Bunga kompetitif&#10;Bebas biaya admin&#10;Setoran awal ringan">{{ old('features') }}</textarea>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Ikon <small class="text-muted"><a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a></small></label>
                    <input type="text" name="icon" class="form-control" value="{{ old('icon','fas fa-piggy-bank') }}" placeholder="fas fa-piggy-bank">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Warna</label>
                    <input type="color" name="color" class="form-control form-control-color" value="{{ old('color','#1a3a6e') }}">
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label class="form-label">Gambar Produk</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Opsional, maks 2MB</small>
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
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
