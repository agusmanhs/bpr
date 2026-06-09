@extends('layouts.admin')
@section('title','Pesan Masuk')
@section('page-title','Pesan Masuk')
@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="fas fa-envelope me-2"></i>Pesan dari Pengunjung</h5>
        @php $unread = $contacts->where('is_read',false)->count() @endphp
        @if($unread > 0)
        <span class="badge bg-danger">{{ $unread }} belum dibaca</span>
        @endif
    </div>
    <div class="admin-card-body p-0">
        <table class="table table-admin mb-0">
            <thead><tr><th>Nama</th><th>Email</th><th>Subjek</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($contacts as $contact)
                <tr class="{{ $contact->is_read ? '' : 'table-warning' }}">
                    <td class="fw-600">{{ $contact->name }}</td>
                    <td><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td>
                    <td>{{ Str::limit($contact->subject,40) }}</td>
                    <td class="text-muted small">{{ $contact->created_at->format('d M Y H:i') }}</td>
                    <td>
                        @if($contact->is_read)
                        <span class="badge bg-secondary">Dibaca</span>
                        @else
                        <span class="badge bg-danger">Baru</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.contacts.show',$contact) }}" class="btn btn-primary btn-sm me-1"><i class="fas fa-eye"></i></a>
                        <form action="{{ route('admin.contacts.destroy',$contact) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5 text-muted"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>Belum ada pesan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($contacts->hasPages())
    <div class="admin-card-body pt-0">{{ $contacts->links() }}</div>
    @endif
</div>
@endsection
