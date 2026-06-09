@extends('layouts.app')
@section('title',$news->title.' – '.\App\Models\Setting::get('site_name','BPR DAN'))
@section('content')

{{-- Page Header --}}
<section class="py-5 mt-5" style="background:linear-gradient(135deg,var(--primary) 0%,#0d2347 100%);">
    <div class="container py-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('news') }}" class="text-white-50">Berita</a></li>
                <li class="breadcrumb-item active text-white">{{ Str::limit($news->title,40) }}</li>
            </ol>
        </nav>
        <h1 class="text-white fw-700 mb-0" style="max-width:700px;line-height:1.35;">{{ $news->title }}</h1>
    </div>
</section>

{{-- Content --}}
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            {{-- Article --}}
            <div class="col-lg-8">
                <article class="bg-white rounded-3 shadow-sm overflow-hidden">
                    @if($news->image)
                    <img src="{{ asset('storage/'.$news->image) }}" alt="{{ $news->title }}" class="w-100" style="max-height:420px;object-fit:cover;">
                    @endif
                    <div class="p-4 p-md-5">
                        <div class="d-flex flex-wrap gap-3 mb-4 pb-4 border-bottom align-items-center">
                            <span class="badge rounded-pill px-3 py-2" style="background:var(--primary-light);color:var(--primary);">{{ ucfirst($news->category) }}</span>
                            <span class="text-muted small"><i class="fas fa-user me-1"></i>{{ $news->author }}</span>
                            <span class="text-muted small"><i class="fas fa-calendar me-1"></i>{{ $news->published_at?->format('d F Y') }}</span>
                            <span class="text-muted small"><i class="fas fa-clock me-1"></i>{{ $news->read_time }} menit baca</span>
                            <span class="text-muted small"><i class="fas fa-eye me-1"></i>{{ number_format($news->views) }} dilihat</span>
                        </div>
                        <div class="article-body" style="font-size:1.05rem;line-height:1.9;color:#333;">
                            {!! nl2br(e($news->content)) !!}
                        </div>
                        {{-- Share --}}
                        <div class="mt-5 pt-4 border-top">
                            <p class="fw-600 mb-3">Bagikan artikel:</p>
                            <div class="d-flex gap-2">
                                <a href="https://wa.me/?text={{ urlencode($news->title.' '.route('news.detail',$news->slug)) }}" target="_blank" class="btn btn-success btn-sm"><i class="fab fa-whatsapp me-1"></i> WhatsApp</a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('news.detail',$news->slug)) }}" target="_blank" class="btn btn-primary btn-sm"><i class="fab fa-facebook me-1"></i> Facebook</a>
                                <button onclick="navigator.clipboard.writeText(window.location.href);alert('Link disalin!')" class="btn btn-outline-secondary btn-sm"><i class="fas fa-link me-1"></i> Salin Link</button>
                            </div>
                        </div>
                    </div>
                </article>
                {{-- Related --}}
                @if($related->count())
                <div class="mt-5">
                    <h4 class="section-title mb-4">Berita Terkait</h4>
                    <div class="row g-3">
                        @foreach($related as $item)
                        <div class="col-md-6">
                            <div class="d-flex gap-3 bg-white rounded-3 p-3 shadow-sm h-100">
                                @if($item->image)
                                <img src="{{ asset('storage/'.$item->image) }}" alt="" style="width:80px;height:80px;object-fit:cover;border-radius:8px;flex-shrink:0;">
                                @endif
                                <div>
                                    <span class="badge mb-1" style="background:var(--primary-light);color:var(--primary);font-size:.65rem;">{{ ucfirst($item->category) }}</span>
                                    <h6 class="mb-1"><a href="{{ route('news.detail',$item->slug) }}" class="text-dark text-decoration-none">{{ Str::limit($item->title,60) }}</a></h6>
                                    <small class="text-muted">{{ $item->published_at?->format('d M Y') }}</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            {{-- Sidebar --}}
            <div class="col-lg-4">
                {{-- Search --}}
                <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
                    <h5 class="fw-700 mb-3">Cari Berita</h5>
                    <form action="{{ route('news') }}" method="GET">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" placeholder="Kata kunci...">
                            <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
                {{-- Kategori --}}
                <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
                    <h5 class="fw-700 mb-3">Kategori</h5>
                    <ul class="list-unstyled mb-0">
                        @foreach(['pengumuman'=>'Pengumuman','berita'=>'Berita','promo'=>'Promo','edukasi'=>'Edukasi'] as $val=>$label)
                        <li class="mb-2"><a href="{{ route('news',['kategori'=>$val]) }}" class="text-decoration-none text-dark d-flex justify-content-between"><span><i class="fas fa-chevron-right me-2 small" style="color:var(--primary);"></i>{{ $label }}</span></a></li>
                        @endforeach
                    </ul>
                </div>
                {{-- Latest --}}
                <div class="bg-white rounded-3 shadow-sm p-4">
                    <h5 class="fw-700 mb-3">Berita Terbaru</h5>
                    @foreach($latest as $item)
                    <div class="d-flex gap-3 mb-3 {{ !$loop->last ? 'pb-3 border-bottom' : '' }}">
                        @if($item->image)
                        <img src="{{ asset('storage/'.$item->image) }}" alt="" style="width:60px;height:60px;object-fit:cover;border-radius:6px;flex-shrink:0;">
                        @endif
                        <div>
                            <h6 class="mb-1 small fw-600"><a href="{{ route('news.detail',$item->slug) }}" class="text-dark text-decoration-none">{{ Str::limit($item->title,55) }}</a></h6>
                            <small class="text-muted">{{ $item->published_at?->format('d M Y') }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
