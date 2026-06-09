@extends('layouts.admin')
@section('title','Testimoni')
@section('page-title','Manajemen Testimoni')
@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fas fa-quote-left me-2"></i>Daftar Testimoni</h5>
        <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Tambah</a>
    </div>
    <div class="admin-card-body p-0">
        <table class="table table-admin mb-0">
            <thead><tr><th>Foto</th><th>Nama</th><th>Posisi</th><th>Rating</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($testimonials as $t)
                <tr>
                    <td>
                        @if($t->avatar)
                            <img src="{{ asset('storage/'.$t->avatar) }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
                        @else
                            <div style="width:40px;height:40px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;">{{ strtoupper(substr($t->name,0,1)) }}</div>
                        @endif
                    </td>
                    <td class="fw-600">{{ $t->name }}</td>
                    <td class="text-muted">{{ $t->position }}{{ $t->company ? ', '.$t->company : '' }}</td>
                    <td>
                        @for($i=1;$i<=5;$i++)<i class="fas fa-star" style="color:{{ $i<=$t->rating?'#ffd700':'#ddd' }};font-size:.8rem;"></i>@endfor
                    </td>
                    <td>@if($t->is_active)<span class="badge-active">Aktif</span>@else<span class="badge-inactive">Nonaktif</span>@endif</td>
                    <td>
                        <a href="{{ route('admin.testimonials.edit',$t) }}" class="btn btn-warning btn-sm me-1"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.testimonials.destroy',$t) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada testimoni.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
