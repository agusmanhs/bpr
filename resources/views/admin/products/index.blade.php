@extends('layouts.admin')
@section('title','Produk')
@section('page-title','Manajemen Produk')
@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fas fa-box-open me-2"></i>Daftar Produk</h5>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Tambah</a>
    </div>
    <div class="admin-card-body p-0">
        <table class="table table-admin mb-0">
            <thead><tr><th>Nama</th><th>Kategori</th><th>Ikon</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td class="fw-600">{{ $product->name }}</td>
                    <td><span class="badge bg-primary">{{ ucfirst($product->category) }}</span></td>
                    <td><i class="{{ $product->icon ?? 'fas fa-box' }}" style="font-size:1.2rem;color:{{ $product->color }};"></i></td>
                    <td>{{ $product->order }}</td>
                    <td>@if($product->is_active)<span class="badge-active">Aktif</span>@else<span class="badge-inactive">Nonaktif</span>@endif</td>
                    <td>
                        <a href="{{ route('admin.products.edit',$product) }}" class="btn btn-warning btn-sm me-1"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.products.destroy',$product) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada produk. <a href="{{ route('admin.products.create') }}">Tambah sekarang</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
