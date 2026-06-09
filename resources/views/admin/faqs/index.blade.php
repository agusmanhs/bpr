@extends('layouts.admin')
@section('title','FAQ')
@section('page-title','Manajemen FAQ')
@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fas fa-question-circle me-2"></i>Daftar FAQ</h5>
        <a href="{{ route('admin.faqs.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Tambah</a>
    </div>
    <div class="admin-card-body p-0">
        <table class="table table-admin mb-0">
            <thead><tr><th>#</th><th>Pertanyaan</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($faqs as $faq)
                <tr>
                    <td class="text-muted">{{ $faq->order }}</td>
                    <td class="fw-600">{{ Str::limit($faq->question,80) }}</td>
                    <td><span class="badge bg-secondary">{{ $faq->category }}</span></td>
                    <td>@if($faq->is_active)<span class="badge-active">Aktif</span>@else<span class="badge-inactive">Nonaktif</span>@endif</td>
                    <td>
                        <a href="{{ route('admin.faqs.edit',$faq) }}" class="btn btn-warning btn-sm me-1"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.faqs.destroy',$faq) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada FAQ.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
