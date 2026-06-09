@extends('layouts.admin')
@section('title','Tambah FAQ')
@section('page-title','Tambah FAQ')
@section('content')
<div class="row"><div class="col-lg-7">
<div class="admin-card">
    <div class="admin-card-header">
        <h5>Form FAQ</h5>
        <a href="{{ route('admin.faqs.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="admin-card-body">
        <form action="{{ route('admin.faqs.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Pertanyaan *</label>
                <textarea name="question" class="form-control" rows="2" placeholder="Tuliskan pertanyaan...">{{ old('question') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Jawaban *</label>
                <textarea name="answer" class="form-control" rows="5" placeholder="Tuliskan jawaban...">{{ old('answer') }}</textarea>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category','umum') }}" placeholder="tabungan, kredit, umum">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Urutan</label>
                    <input type="number" name="order" class="form-control" value="{{ old('order',0) }}" min="0">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" {{ old('is_active',true)?'checked':'' }}>
                        <label class="form-check-label" for="isActive">Aktif</label>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2"><i class="fas fa-save me-1"></i> Simpan</button>
                <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
