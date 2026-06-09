@extends('layouts.admin')
@section('title','Edit Produk')
@section('page-title','Edit Produk')
@section('content')
<div class="row"><div class="col-lg-8">
<div class="admin-card">
    <div class="admin-card-header">
        <h5>Edit: {{ $product->name }}</h5>
        <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="admin-card-body">
        <form action="{{ route('admin.products.update',$product) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Produk *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name',$product->name) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori *</label>
                <select name="category" class="form-select">
                    @foreach(['tabungan'=>'Tabungan','deposito'=>'Deposito','kredit'=>'Kredit'] as $v=>$l)
                    <option value="{{ $v }}" {{ old('category',$product->category)==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description',$product->description) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Fitur-fitur <small class="text-muted">(satu per baris)</small></label>
                <textarea name="features" class="form-control" rows="5">{{ old('features', $product->features ? implode("\n",$product->features) : '') }}</textarea>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Ikon</label>
                    <input type="text" name="icon" class="form-control" value="{{ old('icon',$product->icon) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Warna</label>
                    <input type="color" name="color" class="form-control form-control-color" value="{{ old('color',$product->color ?? '#1a3a6e') }}">
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label class="form-label">Gambar Produk</label>
                @if($product->image)<img src="{{ asset('storage/'.$product->image) }}" style="max-height:80px;border-radius:8px;display:block;margin-bottom:.5rem;">@endif
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti</small>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Urutan</label>
                    <input type="number" name="order" class="form-control" value="{{ old('order',$product->order) }}" min="0">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" {{ old('is_active',$product->is_active)?'checked':'' }}>
                        <label class="form-check-label" for="isActive">Aktif</label>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2"><i class="fas fa-save me-1"></i> Update</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
