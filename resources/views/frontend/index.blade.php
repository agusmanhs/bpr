@extends('layouts.app')
@section('title', \App\Models\Setting::get('site_name','BPR DAN') . ' - Bank Perkreditan Rakyat Terpercaya')

@section('content')

{{-- ═══════════════════════════════════════════
     HERO SLIDER
═══════════════════════════════════════════ --}}
<section id="beranda" class="p-0">
    @if($banners->count())
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">
            @foreach($banners as $banner)
            <div class="swiper-slide hero-slide"
                 style="background-image:url('{{ $banner->image ? asset('storage/'.$banner->image) : 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1600' }}')">
                <div class="container">
                    <div class="hero-content" data-aos="fade-up">
                        <span class="badge-hero mb-3 d-inline-block">{{ \App\Models\Setting::get('site_name','BPR DAN') }}</span>
                        <h1 class="mb-3">{{ $banner->title }}</h1>
                        @if($banner->subtitle)<p class="mb-2 fw-500" style="color:var(--secondary-light);font-size:1.2rem;">{{ $banner->subtitle }}</p>@endif
                        @if($banner->description)<p class="mb-4" style="max-width:550px;">{{ $banner->description }}</p>@endif
                        <div class="d-flex gap-3 flex-wrap">
                            @if($banner->button_text)
                                <a href="{{ $banner->button_url ?? '#produk' }}" class="btn btn-hero-primary btn-lg">{{ $banner->button_text }}</a>
                            @else
                                <a href="#produk" class="btn btn-hero-primary btn-lg">Lihat Produk Kami</a>
                            @endif
                            <a href="#kontak" class="btn btn-hero-outline btn-lg">Hubungi Kami</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next" style="color:#fff;"></div>
        <div class="swiper-button-prev" style="color:#fff;"></div>
    </div>
    @else
    <div class="hero-slide" style="background-image:url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1600');height:100vh;min-height:600px;display:flex;align-items:center;">
        <div class="container">
            <div class="hero-content" data-aos="fade-up">
                <span class="badge-hero mb-3 d-inline-block">{{ \App\Models\Setting::get('site_name','BPR DAN') }}</span>
                <h1 class="mb-3">Solusi Keuangan<br>Terpercaya untuk Anda</h1>
                <p class="mb-4" style="max-width:550px;color:rgba(255,255,255,.85);">Kami hadir untuk membantu Anda meraih mimpi melalui layanan perbankan yang mudah, cepat, dan terpercaya.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#produk" class="btn btn-hero-primary btn-lg">Lihat Produk Kami</a>
                    <a href="#kontak" class="btn btn-hero-outline btn-lg">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </div>
    @endif
</section>

{{-- ═══════════════════════════════════════════
     INFO STRIP
═══════════════════════════════════════════ --}}
<div class="info-strip">
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="strip-item">
                <div class="strip-icon"><i class="fas fa-shield-alt"></i></div>
                <div class="strip-label">Diawasi & Terdaftar</div>
                <div class="strip-value">OJK</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="strip-item">
                <div class="strip-icon" style="background:var(--secondary);"><i class="fas fa-university"></i></div>
                <div class="strip-label">Dijamin Sampai</div>
                <div class="strip-value">LPS Rp 2 M</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="strip-item">
                <div class="strip-icon" style="background:#27ae60;"><i class="fas fa-clock"></i></div>
                <div class="strip-label">Jam Operasional</div>
                <div class="strip-value">{{ \App\Models\Setting::get('office_hours','Senin – Sabtu') }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="strip-item">
                <div class="strip-icon" style="background:#e74c3c;"><i class="fas fa-headset"></i></div>
                <div class="strip-label">Customer Service</div>
                <div class="strip-value">{{ \App\Models\Setting::get('phone','(021) 000-0000') }}</div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════
     LAYANAN UNGGULAN
═══════════════════════════════════════════ --}}
<section id="produk" style="background:#fff;">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-badge">Produk & Layanan</span>
            <h2 class="section-title">Solusi Keuangan Lengkap</h2>
            <div class="section-divider mx-auto"></div>
            <p class="text-muted" style="max-width:550px;margin:0 auto;">Kami menyediakan berbagai produk perbankan yang dirancang untuk memenuhi kebutuhan finansial Anda.</p>
        </div>

        @php
            $tabungan  = $products->where('category','tabungan');
            $deposito  = $products->where('category','deposito');
            $kredit    = $products->where('category','kredit');
            $catLabels = ['tabungan'=>'Tabungan','deposito'=>'Deposito','kredit'=>'Kredit'];
            $catIcons  = ['tabungan'=>'fas fa-piggy-bank','deposito'=>'fas fa-coins','kredit'=>'fas fa-hand-holding-usd'];
            $catColors = ['tabungan'=>'#1a3a6e','deposito'=>'#c8973a','kredit'=>'#27ae60'];
        @endphp

        @if($products->count())
        <!-- Tab Navigation -->
        <ul class="nav nav-pills justify-content-center mb-4" id="productTab" data-aos="fade-up">
            <li class="nav-item"><button class="nav-link active px-4" data-bs-toggle="tab" data-bs-target="#tab-tabungan">
                <i class="fas fa-piggy-bank me-2"></i>Tabungan</button></li>
            <li class="nav-item"><button class="nav-link px-4" data-bs-toggle="tab" data-bs-target="#tab-deposito">
                <i class="fas fa-coins me-2"></i>Deposito</button></li>
            <li class="nav-item"><button class="nav-link px-4" data-bs-toggle="tab" data-bs-target="#tab-kredit">
                <i class="fas fa-hand-holding-usd me-2"></i>Kredit</button></li>
        </ul>
        <div class="tab-content" data-aos="fade-up" data-aos-delay="100">
            @foreach(['tabungan','deposito','kredit'] as $cat)
            <div class="tab-pane fade {{ $cat === 'tabungan' ? 'show active' : '' }}" id="tab-{{ $cat }}">
                <div class="row g-4">
                    @forelse($products->where('category',$cat) as $product)
                    <div class="col-md-6 col-lg-4">
                        <div class="service-card h-100">
                            <div class="icon-wrap" style="background:{{ $product->color ?? $catColors[$cat] }}20;">
                                <i class="{{ $product->icon ?: $catIcons[$cat] }}" style="color:{{ $product->color ?? $catColors[$cat] }};"></i>
                            </div>
                            <h4>{{ $product->name }}</h4>
                            <p>{{ $product->description }}</p>
                            @if($product->features)
                            <ul>
                                @foreach($product->features as $feat)
                                <li><i class="fas fa-check-circle"></i> {{ $feat }}</li>
                                @endforeach
                            </ul>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center text-muted py-4">Belum ada produk {{ $catLabels[$cat] }}.</div>
                    @endforelse
                </div>
            </div>
            @endforeach
        </div>
        @else
        <!-- Default Cards jika tidak ada produk -->
        <div class="row g-4" data-aos="fade-up">
            @foreach([
                ['icon'=>'fas fa-piggy-bank','color'=>'#1a3a6e','name'=>'Tabungan','desc'=>'Simpan uang Anda dengan aman dan dapatkan bunga kompetitif. Tersedia berbagai jenis tabungan sesuai kebutuhan.','feats'=>['Bunga kompetitif','Bebas biaya admin','Setoran awal ringan']],
                ['icon'=>'fas fa-coins','color'=>'#c8973a','name'=>'Deposito','desc'=>'Investasikan dana Anda dengan bunga tetap dan menggiurkan. Tersedia berbagai pilihan tenor sesuai kebutuhan Anda.','feats'=>['Bunga tetap & menarik','Tenor 1-24 bulan','Dijamin LPS']],
                ['icon'=>'fas fa-hand-holding-usd','color'=>'#27ae60','name'=>'Kredit','desc'=>'Dapatkan modal usaha atau kebutuhan konsumtif dengan proses cepat, syarat mudah, dan bunga bersaing.','feats'=>['Proses cepat','Bunga ringan','Agunan fleksibel']],
            ] as $svc)
            <div class="col-md-4">
                <div class="service-card h-100">
                    <div class="icon-wrap" style="background:{{ $svc['color'] }}20;">
                        <i class="{{ $svc['icon'] }}" style="color:{{ $svc['color'] }};"></i>
                    </div>
                    <h4>{{ $svc['name'] }}</h4>
                    <p>{{ $svc['desc'] }}</p>
                    <ul>
                        @foreach($svc['feats'] as $f)<li><i class="fas fa-check-circle"></i> {{ $f }}</li>@endforeach
                    </ul>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

{{-- ═══════════════════════════════════════════
     TENTANG KAMI
═══════════════════════════════════════════ --}}
<section id="tentang" class="about-section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="about-img-wrap">
                    @if(\App\Models\Setting::get('about_image'))
                    <img src="{{ asset('storage/'.\App\Models\Setting::get('about_image')) }}" class="img-fluid w-100" alt="Tentang BPR DAN">
                    @else
                    <img src="https://images.unsplash.com/photo-1560520031-3a4dc4e9de0c?w=600" class="img-fluid w-100" alt="Tentang BPR DAN">
                    @endif
                    <div class="about-badge-float">
                        <div class="num">{{ \App\Models\Setting::get('years_serving','20+') }}</div>
                        <div class="lbl">Tahun Melayani</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <span class="section-badge">Tentang Kami</span>
                <h2 class="section-title">{{ \App\Models\Setting::get('site_name','BPR DAN') }}</h2>
                <div class="section-divider left"></div>
                <p class="text-muted mb-4" style="line-height:1.9;">
                    {{ \App\Models\Setting::get('site_description', 'BPR DAN adalah Bank Perkreditan Rakyat yang berdiri dengan komitmen untuk melayani kebutuhan finansial masyarakat. Kami beroperasi dengan prinsip kehati-hatian dan profesionalisme dalam memberikan layanan perbankan terbaik.') }}
                </p>
                <div class="row g-3 mb-4">
                    @foreach([
                        ['icon'=>'fas fa-shield-alt','color'=>'#1a3a6e','title'=>\App\Models\Setting::get('about_poin1_judul','Terpercaya'),'desc'=>\App\Models\Setting::get('about_poin1_desc','Terdaftar dan diawasi OJK')],
                        ['icon'=>'fas fa-handshake','color'=>'#c8973a','title'=>\App\Models\Setting::get('about_poin2_judul','Profesional'),'desc'=>\App\Models\Setting::get('about_poin2_desc','Tim berpengalaman di bidangnya')],
                        ['icon'=>'fas fa-bolt','color'=>'#27ae60','title'=>\App\Models\Setting::get('about_poin3_judul','Cepat & Mudah'),'desc'=>\App\Models\Setting::get('about_poin3_desc','Proses layanan yang efisien')],
                        ['icon'=>'fas fa-heart','color'=>'#e74c3c','title'=>\App\Models\Setting::get('about_poin4_judul','Peduli'),'desc'=>\App\Models\Setting::get('about_poin4_desc','Berorientasi pada kepuasan nasabah')],
                    ] as $v)
                    <div class="col-6">
                        <div class="d-flex gap-3 align-items-start">
                            <div style="width:44px;height:44px;background:{{ $v['color'] }}15;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="{{ $v['icon'] }}" style="color:{{ $v['color'] }};"></i>
                            </div>
                            <div>
                                <div style="font-weight:700;font-size:.9rem;color:var(--primary);">{{ $v['title'] }}</div>
                                <div style="font-size:.8rem;color:#888;">{{ $v['desc'] }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="row g-3">
                    @foreach([
                        ['num'=>\App\Models\Setting::get('stat_nasabah','10.000+'),'lbl'=>'Nasabah Aktif'],
                        ['num'=>\App\Models\Setting::get('stat_dana','Rp 50M+'),'lbl'=>'Dana Tersalurkan'],
                        ['num'=>\App\Models\Setting::get('stat_kepuasan','98%'),'lbl'=>'Kepuasan Nasabah'],
                    ] as $s)
                    <div class="col-4">
                        <div class="stat-item text-center p-3" style="background:#fff;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,.06);">
                            <div class="num" style="font-size:1.5rem;font-weight:800;color:var(--primary);">{{ $s['num'] }}</div>
                            <div class="lbl" style="font-size:.75rem;color:#888;">{{ $s['lbl'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     SUKU BUNGA
═══════════════════════════════════════════ --}}
<section id="suku-bunga" style="background:#fff;">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-badge">Informasi Keuangan</span>
            <h2 class="section-title">Suku Bunga</h2>
            <div class="section-divider mx-auto"></div>
            <p class="text-muted">Nikmati suku bunga kompetitif yang kami tawarkan untuk semua produk</p>
        </div>
        @if($rates->count())
        <div class="row g-4">
            @foreach(['tabungan'=>'Tabungan','deposito'=>'Deposito','kredit'=>'Kredit'] as $type => $label)
            @if(isset($rates[$type]) && $rates[$type]->count())
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="rate-card">
                    <div class="rate-header">
                        <h5><i class="{{ ['tabungan'=>'fas fa-piggy-bank','deposito'=>'fas fa-coins','kredit'=>'fas fa-hand-holding-usd'][$type] }} me-2"></i>{{ $label }}</h5>
                    </div>
                    <div class="p-0">
                        <table class="table table-hover rate-table mb-0">
                            <thead><tr><th>Produk</th><th>Periode</th><th>Bunga/Th</th></tr></thead>
                            <tbody>
                                @foreach($rates[$type] as $rate)
                                <tr>
                                    <td class="fw-600">{{ $rate->name }}</td>
                                    <td>{{ $rate->period ?? '-' }}</td>
                                    <td><span class="rate-percentage">{{ number_format($rate->rate,2) }}%</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
            @endforeach
        </div>
        <p class="text-center text-muted mt-3" style="font-size:.82rem;">
            *Suku bunga dapat berubah sewaktu-waktu. Hubungi kami untuk informasi terkini.
        </p>
        @else
        <div class="row g-4">
            @foreach([['Tabungan','fas fa-piggy-bank',['Tabungan Harian'=>['Harian','3.50%'],
                        'Tabungan Berencana'=>['Bulanan','4.00%']]],
                       ['Deposito','fas fa-coins',['Deposito 1 Bulan'=>['1 Bulan','5.00%'],
                        'Deposito 3 Bulan'=>['3 Bulan','5.50%'],'Deposito 12 Bulan'=>['12 Bulan','6.50%']]],
                       ['Kredit','fas fa-hand-holding-usd',['Kredit Usaha Mikro'=>['24 Bulan','12.00%'],
                        'Kredit Konsumtif'=>['36 Bulan','14.00%']]]] as [$label,$icon,$items])
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="rate-card">
                    <div class="rate-header"><h5><i class="{{ $icon }} me-2"></i>{{ $label }}</h5></div>
                    <table class="table rate-table mb-0">
                        <thead><tr><th>Produk</th><th>Periode</th><th>Bunga/Th</th></tr></thead>
                        <tbody>
                            @foreach($items as $nm => $v)
                            <tr><td class="fw-600">{{ $nm }}</td><td>{{ $v[0] }}</td><td><span class="rate-percentage">{{ $v[1] }}</span></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

{{-- ═══════════════════════════════════════════
     BERITA & INFORMASI
═══════════════════════════════════════════ --}}
@if($news->count())
<section id="berita" style="background:var(--light-bg);">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5" data-aos="fade-up">
            <div>
                <span class="section-badge">Informasi Terkini</span>
                <h2 class="section-title mb-0">Berita & Pengumuman</h2>
                <div class="section-divider left mt-3 mb-0"></div>
            </div>
            <a href="{{ route('news') }}" class="btn btn-outline-custom d-none d-md-inline-block">Semua Berita <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4">
            @foreach($news as $article)
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <a href="{{ route('news.detail', $article->slug) }}" class="text-decoration-none">
                    <div class="news-card">
                        <img src="{{ $article->image ? asset('storage/'.$article->image) : 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=400' }}" alt="{{ $article->title }}">
                        <div class="news-card-body">
                            @php $catColor=['pengumuman'=>'#e74c3c','berita'=>'#1a3a6e','promo'=>'#c8973a','edukasi'=>'#27ae60']; @endphp
                            <span class="news-badge" style="background:{{ ($catColor[$article->category] ?? '#1a3a6e') }}20;color:{{ $catColor[$article->category] ?? '#1a3a6e' }};">
                                {{ ucfirst($article->category) }}
                            </span>
                            <h5>{{ $article->title }}</h5>
                            <p>{{ Str::limit($article->excerpt ?: strip_tags($article->content), 100) }}</p>
                            <div class="news-meta d-flex justify-content-between mt-2">
                                <span><i class="far fa-calendar me-1"></i>{{ $article->published_at?->format('d M Y') }}</span>
                                <span class="text-primary fw-600">Baca selengkapnya →</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4 d-md-none">
            <a href="{{ route('news') }}" class="btn btn-outline-custom">Semua Berita</a>
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════
     TESTIMONI
═══════════════════════════════════════════ --}}
@if($testimonials->count())
<section class="testi-section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-badge" style="background:rgba(255,255,255,.15);color:#fff;">Testimoni</span>
            <h2 class="section-title" style="color:#fff;">Apa Kata Nasabah Kami</h2>
            <div class="section-divider mx-auto"></div>
        </div>
        <div class="swiper testi-swiper" data-aos="fade-up">
            <div class="swiper-wrapper pb-4">
                @foreach($testimonials as $testi)
                <div class="swiper-slide">
                    <div class="testi-card">
                        <div class="stars mb-3">
                            @for($i=1;$i<=5;$i++)<i class="fas fa-star{{ $i > $testi->rating ? ' opacity-25' : '' }}"></i>@endfor
                        </div>
                        <p class="mb-4">"{{ $testi->content }}"</p>
                        <div class="author d-flex align-items-center gap-3">
                            @if($testi->avatar)
                                <img src="{{ asset('storage/'.$testi->avatar) }}" alt="{{ $testi->name }}">
                            @else
                                <div style="width:48px;height:48px;border-radius:50%;background:var(--secondary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;border:2px solid var(--secondary);">{{ strtoupper(substr($testi->name,0,1)) }}</div>
                            @endif
                            <div>
                                <div class="author-name">{{ $testi->name }}</div>
                                <div class="author-pos">{{ $testi->position }}{{ $testi->company ? ', '.$testi->company : '' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════
     GALERI
═══════════════════════════════════════════ --}}
@if($gallery->count())
<section id="galeri" style="background:#fff;">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-badge">Galeri</span>
            <h2 class="section-title">Dokumentasi Kami</h2>
            <div class="section-divider mx-auto"></div>
        </div>
        <div class="row g-3" data-aos="fade-up">
            @foreach($gallery as $photo)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal"
                     data-img="{{ asset('storage/'.$photo->image) }}" data-title="{{ $photo->title }}">
                    <img src="{{ asset('storage/'.$photo->image) }}" alt="{{ $photo->title }}">
                    <div class="overlay"><span>{{ $photo->title }}</span></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Gallery Modal -->
<div class="modal fade" id="galleryModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:16px;overflow:hidden;">
            <div class="modal-header" style="border:none;">
                <h6 class="modal-title fw-700" id="galleryModalTitle"></h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <img id="galleryModalImg" src="" class="img-fluid w-100" alt="">
            </div>
        </div>
    </div>
</div>
@endif

{{-- ═══════════════════════════════════════════
     FAQ
═══════════════════════════════════════════ --}}
@if($faqs->count())
<section class="faq-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-4" data-aos="fade-right">
                <span class="section-badge">FAQ</span>
                <h2 class="section-title">Pertanyaan yang Sering Diajukan</h2>
                <div class="section-divider left"></div>
                <p class="text-muted mb-4">Tidak menemukan jawaban yang Anda cari? Hubungi kami langsung.</p>
                <a href="#kontak" class="btn btn-primary-custom">Hubungi Kami</a>
            </div>
            <div class="col-lg-8" data-aos="fade-left">
                <div class="accordion" id="faqAccordion">
                    @foreach($faqs as $faq)
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq{{ $faq->id }}">
                                {{ $faq->question }}
                            </button>
                        </h2>
                        <div id="faq{{ $faq->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                             data-bs-parent="#faqAccordion">
                            <div class="accordion-body">{{ $faq->answer }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════
     TRUST & MITRA
═══════════════════════════════════════════ --}}
<section class="mitra-section">
    <div class="container">
        <div class="text-center mb-4" data-aos="fade-up">
            <p class="text-muted fw-600 text-uppercase" style="letter-spacing:2px;font-size:.82rem;">Diawasi & Dijamin Oleh</p>
        </div>
        <div class="row g-3 justify-content-center" data-aos="fade-up">
            @foreach([
                ['fas fa-shield-alt','OJK','Otoritas Jasa Keuangan'],
                ['fas fa-university','LPS','Lembaga Penjamin Simpanan'],
                ['fas fa-file-contract','BI','Bank Indonesia'],
                ['fas fa-balance-scale','POJK','Peraturan OJK'],
            ] as $mitra)
            <div class="col-6 col-md-3">
                <div class="trust-badge">
                    <i class="{{ $mitra[0] }}"></i>
                    <p class="mt-2 mb-0">{{ $mitra[1] }}</p>
                    <small class="text-muted">{{ $mitra[2] }}</small>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     KONTAK
═══════════════════════════════════════════ --}}
<section id="kontak" class="contact-section">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="section-badge" style="background:rgba(255,255,255,.15);color:#fff;">Kontak</span>
                <h2 class="section-title" style="color:#fff;">Hubungi Kami</h2>
                <div class="section-divider left"></div>
                <p style="color:rgba(255,255,255,.75);margin-bottom:2rem;">Kami siap membantu Anda. Jangan ragu untuk menghubungi kami melalui salah satu cara berikut.</p>

                <div class="contact-info-item">
                    <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="text">
                        <h6>Alamat</h6>
                        <p>{{ \App\Models\Setting::get('address','Jl. Contoh No. 1, Kota') }}</p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="icon"><i class="fas fa-phone"></i></div>
                    <div class="text">
                        <h6>Telepon</h6>
                        <p>{{ \App\Models\Setting::get('phone','(021) 000-0000') }}</p>
                    </div>
                </div>
                @if(\App\Models\Setting::get('whatsapp'))
                <div class="contact-info-item">
                    <div class="icon" style="background:#25d366;"><i class="fab fa-whatsapp"></i></div>
                    <div class="text">
                        <h6>WhatsApp</h6>
                        <p><a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp') }}" target="_blank" style="color:rgba(255,255,255,.8);">+{{ \App\Models\Setting::get('whatsapp') }}</a></p>
                    </div>
                </div>
                @endif
                <div class="contact-info-item">
                    <div class="icon"><i class="fas fa-envelope"></i></div>
                    <div class="text">
                        <h6>Email</h6>
                        <p>{{ \App\Models\Setting::get('email','info@bprdan.co.id') }}</p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="icon"><i class="far fa-clock"></i></div>
                    <div class="text">
                        <h6>Jam Operasional</h6>
                        <p>{{ \App\Models\Setting::get('office_hours','Senin – Jumat: 08.00 – 16.00 | Sabtu: 08.00 – 13.00') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <div class="contact-form-wrap">
                    <h4 class="fw-700 mb-4" style="color:var(--primary);">Kirim Pesan</h4>
                    @if(session('success'))
                    <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
                    @endif
                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-600">Nama Lengkap *</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       placeholder="Nama Anda" value="{{ old('name') }}">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-600">Email *</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       placeholder="email@example.com" value="{{ old('email') }}">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-600">No. Telepon</label>
                                <input type="tel" name="phone" class="form-control" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-600">Subjek *</label>
                                <select name="subject" class="form-select @error('subject') is-invalid @enderror">
                                    <option value="">Pilih Subjek</option>
                                    <option value="Informasi Tabungan" {{ old('subject')=='Informasi Tabungan'?'selected':'' }}>Informasi Tabungan</option>
                                    <option value="Informasi Deposito" {{ old('subject')=='Informasi Deposito'?'selected':'' }}>Informasi Deposito</option>
                                    <option value="Pengajuan Kredit" {{ old('subject')=='Pengajuan Kredit'?'selected':'' }}>Pengajuan Kredit</option>
                                    <option value="Keluhan & Saran" {{ old('subject')=='Keluhan & Saran'?'selected':'' }}>Keluhan & Saran</option>
                                    <option value="Lainnya" {{ old('subject')=='Lainnya'?'selected':'' }}>Lainnya</option>
                                </select>
                                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-600">Pesan *</label>
                                <textarea name="message" class="form-control @error('message') is-invalid @enderror"
                                          rows="5" placeholder="Tulis pesan Anda...">{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary-custom w-100 py-3">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @if(\App\Models\Setting::get('maps_url'))
        <div class="mt-5" data-aos="fade-up">
            <div style="border-radius:16px;overflow:hidden;height:350px;">
                <iframe src="{{ \App\Models\Setting::get('maps_url') }}" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
        @endif
    </div>
</section>

@endsection

@section('scripts')
<script>
// Hero Swiper
@if($banners->count() > 1)
new Swiper('.hero-swiper', {
    loop: true,
    autoplay: { delay: 5000, disableOnInteraction: false },
    pagination: { el: '.hero-swiper .swiper-pagination', clickable: true },
    navigation: { nextEl: '.hero-swiper .swiper-button-next', prevEl: '.hero-swiper .swiper-button-prev' },
    effect: 'fade',
    fadeEffect: { crossFade: true },
});
@endif

// Testimoni Swiper
new Swiper('.testi-swiper', {
    loop: true,
    autoplay: { delay: 4000 },
    slidesPerView: 1,
    spaceBetween: 20,
    pagination: { el: '.testi-swiper .swiper-pagination', clickable: true },
    breakpoints: { 768: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } },
});

// Gallery modal
document.querySelectorAll('.gallery-item').forEach(item => {
    item.addEventListener('click', () => {
        document.getElementById('galleryModalImg').src = item.dataset.img;
        document.getElementById('galleryModalTitle').textContent = item.dataset.title;
    });
});

// Counter animation
function animateCounter(el) {
    const target = parseInt(el.dataset.target);
    let count = 0;
    const step = target / 60;
    const timer = setInterval(() => {
        count += step;
        if (count >= target) { count = target; clearInterval(timer); }
        el.textContent = Math.round(count).toLocaleString();
    }, 16);
}
</script>
@endsection
