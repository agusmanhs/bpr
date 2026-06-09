@extends('layouts.app')
@section('title','Berita & Pengumuman – '.\App\Models\Setting::get('site_name','BPR DAN'))
@section('content')

{{-- Page Header --}}
<section class="py-5 mt-5" style="background:linear-gradient(135deg,var(--primary) 0%,#0d2347 100%);">
    <div class="container py-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Beranda</a></li>
                <li class="breadcrumb-item active text-white">Berita</li>
            </ol>
        </nav>
        <h1 class="text-white fw-700 mb-1">Berita & Pengumuman</h1>
        <p class="text-white-50 mb-0">Informasi terbaru dari {{ \App\Models\Setting::get('site_name','BPR DAN') }}</p>
    </div>
</section>

{{-- News Grid --}}
<section class="section-padding">
    <div class="container">
        {{-- Filter Kategori --}}
        <div class="mb-4 d-flex flex-wrap gap-2">
            <a href="{{ route('news') }}" class="btn {{ !request('kategori') ? 'btn-primary' : 'btn-outline-primary' }} btn-sm rounded-pill">Semua</a>
            @foreach(['pengumuman'=>'Pengumuman','berita'=>'Berita','promo'=>'Promo','edukasi'=>'Edukasi'] as $val=>$label)
            <a href="{{ route('news',['kategori'=>$val]) }}" class="btn {{ request('kategori')==$val ? 'btn-primary' : 'btn-outline-primary' }} btn-sm rounded-pill">{{ $label }}</a>
            @endforeach
        </div>

        @if($news->count())
        <div class="row g-4">
            @foreach($news as $item)
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                <div class="news-card h-100">
                    <div class="news-card-img" style="overflow:hidden;border-radius:12px 12px 0 0;height:200px;">
                        @if($item->image)
                        <img src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->title }}" style="width:100%;height:100%;object-fit:cover;transition:.3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                        @else
                        <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--primary),var(--secondary));display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-newspaper fa-3x text-white opacity-50"></i>
                        </div>
                        @endif
                    </div>
                    <div class="news-card-body p-4">
                        <div class="d-flex gap-2 mb-2">
                            <span class="badge" style="background:var(--primary-light);color:var(--primary);font-size:.7rem;">{{ ucfirst($item->category) }}</span>
                            <span class="text-muted small">{{ $item->read_time }} menit baca</span>
                        </div>
                        <h5 class="fw-700 mb-2" style="line-height:1.4;">
                            <a href="{{ route('news.detail',$item->slug) }}" class="text-dark text-decoration-none hover-primary">{{ $item->title }}</a>
                        </h5>
                        <p class="text-muted small mb-3">{{ $item->excerpt }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small"><i class="fas fa-calendar me-1"></i>{{ $item->published_at?->format('d M Y') }}</span>
                            <a href="{{ route('news.detail',$item->slug) }}" class="btn btn-sm btn-outline-primary">Selengkapnya</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-5 d-flex justify-content-center">
            {{ $news->appends(request()->query())->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-newspaper fa-3x text-muted mb-3 d-block"></i>
            <h5 class="text-muted">Belum ada berita tersedia.</h5>
        </div>
        @endif
    </div>
</section>

<style>
.news-card { background:#fff; border-radius:12px; box-shadow:0 2px 16px rgba(0,0,0,.07); transition:.3s; }
.news-card:hover { box-shadow:0 8px 32px rgba(26,58,110,.15); transform:translateY(-4px); }
.hover-primary:hover { color:var(--primary) !important; }
</style>
@endsection
