@extends('layouts.admin')
@section('title','Suku Bunga')
@section('page-title','Manajemen Suku Bunga')
@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fas fa-percent me-2"></i>Daftar Suku Bunga</h5>
        <a href="{{ route('admin.rates.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Tambah</a>
    </div>
    <div class="admin-card-body p-0">
        <table class="table table-admin mb-0">
            <thead><tr><th>Tipe</th><th>Nama</th><th>Periode</th><th>Bunga (%)</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($rates as $rate)
                <tr>
                    <td><span class="badge bg-{{ ['tabungan'=>'primary','deposito'=>'warning','kredit'=>'success'][$rate->type] ?? 'secondary' }}">{{ ucfirst($rate->type) }}</span></td>
                    <td class="fw-600">{{ $rate->name }}</td>
                    <td>{{ $rate->period ?? '-' }}</td>
                    <td><strong style="color:var(--secondary);font-size:1.1rem;">{{ number_format($rate->rate,2) }}%</strong></td>
                    <td>@if($rate->is_active)<span class="badge-active">Aktif</span>@else<span class="badge-inactive">Nonaktif</span>@endif</td>
                    <td>
                        <a href="{{ route('admin.rates.edit',$rate) }}" class="btn btn-warning btn-sm me-1"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.rates.destroy',$rate) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada data suku bunga.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
