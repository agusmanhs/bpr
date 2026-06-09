@extends('layouts.admin')
@section('title','Dashboard')
@section('page-title','Dashboard')

@section('content')
<div class="row g-3 mb-4">
    @foreach([
        ['label'=>'Banner Aktif','value'=>$stats['banners'],'icon'=>'fas fa-images','color'=>'#1a3a6e'],
        ['label'=>'Total Produk','value'=>$stats['products'],'icon'=>'fas fa-box-open','color'=>'#c8973a'],
        ['label'=>'Total Berita','value'=>$stats['news'],'icon'=>'fas fa-newspaper','color'=>'#27ae60'],
        ['label'=>'Pesan Baru','value'=>$stats['contacts'],'icon'=>'fas fa-envelope','color'=>'#e74c3c'],
    ] as $stat)
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:{{ $stat['color'] }}20;">
                <i class="{{ $stat['icon'] }}" style="color:{{ $stat['color'] }};"></i>
            </div>
            <div>
                <div class="stat-num">{{ $stat['value'] }}</div>
                <div class="stat-label">{{ $stat['label'] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3">
    <!-- Pesan Terbaru -->
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fas fa-envelope me-2" style="color:#e74c3c;"></i>Pesan Terbaru</h5>
                <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-outline-secondary" style="font-size:.75rem;">Lihat Semua</a>
            </div>
            <div class="admin-card-body p-0">
                <table class="table table-admin mb-0">
                    <thead><tr><th>Nama</th><th>Subjek</th><th>Waktu</th><th></th></tr></thead>
                    <tbody>
                        @forelse($latestContacts as $c)
                        <tr>
                            <td>
                                <div class="fw-600 {{ !$c->is_read ? 'text-primary' : '' }}">{{ $c->name }}</div>
                                <div style="font-size:.75rem;color:#888;">{{ $c->email }}</div>
                            </td>
                            <td>{{ Str::limit($c->subject,30) }}</td>
                            <td style="font-size:.78rem;color:#888;">{{ $c->created_at->diffForHumans() }}</td>
                            <td>
                                <a href="{{ route('admin.contacts.show',$c) }}" class="btn btn-sm btn-outline-primary">Baca</a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pesan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Berita Terbaru -->
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fas fa-newspaper me-2" style="color:#27ae60;"></i>Berita Terbaru</h5>
                <a href="{{ route('admin.news.index') }}" class="btn btn-sm btn-outline-secondary" style="font-size:.75rem;">Lihat Semua</a>
            </div>
            <div class="admin-card-body p-0">
                <table class="table table-admin mb-0">
                    <thead><tr><th>Judul</th><th>Status</th><th>Tanggal</th></tr></thead>
                    <tbody>
                        @forelse($latestNews as $n)
                        <tr>
                            <td>
                                <div class="fw-600">{{ Str::limit($n->title,40) }}</div>
                                <div style="font-size:.75rem;color:#888;">{{ ucfirst($n->category) }}</div>
                            </td>
                            <td>
                                @if($n->is_published)
                                    <span class="badge-active">Tayang</span>
                                @else
                                    <span class="badge-inactive">Draft</span>
                                @endif
                            </td>
                            <td style="font-size:.78rem;color:#888;">{{ $n->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada berita.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="row g-3 mt-1">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header"><h5>Menu Cepat</h5></div>
            <div class="admin-card-body">
                <div class="d-flex flex-wrap gap-2">
                    @foreach([
                        ['route'=>'admin.banners.create','icon'=>'fas fa-plus','label'=>'Tambah Banner','color'=>'primary'],
                        ['route'=>'admin.products.create','icon'=>'fas fa-plus','label'=>'Tambah Produk','color'=>'warning'],
                        ['route'=>'admin.news.create','icon'=>'fas fa-plus','label'=>'Tulis Berita','color'=>'success'],
                        ['route'=>'admin.rates.create','icon'=>'fas fa-plus','label'=>'Tambah Suku Bunga','color'=>'info'],
                        ['route'=>'admin.settings.index','icon'=>'fas fa-cog','label'=>'Pengaturan','color'=>'secondary'],
                    ] as $link)
                    <a href="{{ route($link['route']) }}" class="btn btn-{{ $link['color'] }} btn-sm text-white">
                        <i class="{{ $link['icon'] }} me-1"></i>{{ $link['label'] }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
