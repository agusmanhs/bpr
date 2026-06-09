@extends('layouts.admin')
@section('title','Tambah Suku Bunga')
@section('page-title','Tambah Suku Bunga')
@section('content')
<div class="row"><div class="col-lg-6">
<div class="admin-card">
    <div class="admin-card-header">
        <h5>Form Suku Bunga</h5>
        <a href="{{ route('admin.rates.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="admin-card-body">
        <form action="{{ route('admin.rates.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Tipe *</label>
                <select name="type" class="form-select @error('type') is-invalid @enderror">
                    <option value="">Pilih Tipe</option>
                    @foreach(['tabungan'=>'Tabungan','deposito'=>'Deposito','kredit'=>'Kredit'] as $v=>$l)
                    <option value="{{ $v }}" {{ old('type')==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
                @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Produk *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="cth: Tabungan Harian">
            </div>
            <div class="mb-3">
                <label class="form-label">Periode</label>
                <input type="text" name="period" class="form-control" value="{{ old('period') }}" placeholder="cth: 1 Bulan, Per Tahun">
            </div>
            <div class="mb-3">
                <label class="form-label">Bunga (% per tahun) *</label>
                <div class="input-group">
                    <input type="number" name="rate" class="form-control @error('rate') is-invalid @enderror"
                           value="{{ old('rate') }}" step="0.01" min="0" max="100" placeholder="3.50">
                    <span class="input-group-text">%</span>
                </div>
                @error('rate')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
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
                <a href="{{ route('admin.rates.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
