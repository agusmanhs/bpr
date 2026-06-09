@extends('layouts.admin')
@section('title','Detail Pesan')
@section('page-title','Detail Pesan')
@section('content')
<div class="row"><div class="col-lg-7">
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fas fa-envelope-open me-2"></i>Detail Pesan</h5>
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="admin-card-body">
        <div class="mb-4">
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label text-muted small">Nama</label>
                    <p class="fw-600 mb-0">{{ $contact->name }}</p>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small">Email</label>
                    <p class="mb-0"><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></p>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small">Telepon</label>
                    <p class="mb-0">{{ $contact->phone ?: '-' }}</p>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small">Tanggal</label>
                    <p class="mb-0 text-muted">{{ $contact->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div class="col-12">
                    <label class="form-label text-muted small">Subjek</label>
                    <p class="fw-600 mb-0">{{ $contact->subject }}</p>
                </div>
                <div class="col-12">
                    <label class="form-label text-muted small">Pesan</label>
                    <div class="bg-light rounded p-3" style="white-space:pre-wrap;font-size:.95rem;">{{ $contact->message }}</div>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}" class="btn btn-primary"><i class="fas fa-reply me-1"></i> Balas Email</a>
            <form action="{{ route('admin.contacts.destroy',$contact) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger"><i class="fas fa-trash me-1"></i> Hapus</button>
            </form>
        </div>
    </div>
</div>
</div></div>
@endsection
