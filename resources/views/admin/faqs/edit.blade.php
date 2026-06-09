@extends('layouts.admin')
@section('title','Edit FAQ')
@section('page-title','Edit FAQ')
@section('content')
<div class="row"><div class="col-lg-7">
<div class="admin-card">
    <div class="admin-card-header">
        <h5>Edit FAQ</h5>
        <a href="{{ route('admin.faqs.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="admin-card-body">
        <form action="{{ route('admin.faqs.update',$faq) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Pertanyaan *</label>
                <textarea name="question" class="form-control" rows="2">{{ old('question',$faq->question) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Jawaban *</label>
                <textarea name="answer" class="form-control" rows="5">{{ old('answer',$faq->answer) }}</textarea>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category',$faq->category) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Urutan</label>
                    <input type="number" name="order" class="form-control" value="{{ old('order',$faq->order) }}" min="0">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" {{ old('is_active',$faq->is_active)?'checked':'' }}>
                        <label class="form-check-label" for="isActive">Aktif</label>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2"><i class="fas fa-save me-1"></i> Update</button>
                <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
