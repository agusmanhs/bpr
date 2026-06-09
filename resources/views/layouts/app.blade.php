<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ \App\Models\Setting::get('site_description', 'BPR DAN - Bank Perkreditan Rakyat terpercaya') }}">
    <title>@yield('title', \App\Models\Setting::get('site_name', 'BPR DAN'))</title>
    <link rel="icon" type="image/x-icon" href="{{ \App\Models\Setting::get('site_favicon') ? asset('storage/'.\App\Models\Setting::get('site_favicon')) : asset('favicon.ico') }}">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <!-- AOS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">

    <style>
        :root {
            --primary: #1a3a6e;
            --primary-dark: #0f2347;
            --secondary: #c8973a;
            --secondary-light: #e8b86d;
            --light-bg: #f5f7fa;
            --text-dark: #2c3e50;
            --text-muted: #6c757d;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar-main {
            background: rgba(26, 58, 110, 0.97);
            backdrop-filter: blur(10px);
            padding: 0.75rem 0;
            transition: all 0.3s ease;
            box-shadow: 0 2px 20px rgba(0,0,0,0.15);
        }
        .navbar-main.scrolled { padding: 0.5rem 0; }
        .navbar-brand img { height: 45px; }
        .navbar-brand .brand-text { color: #fff; font-weight: 700; font-size: 1.3rem; line-height: 1.1; }
        .navbar-brand .brand-sub  { color: var(--secondary-light); font-size: 0.7rem; letter-spacing: 1px; }
        .navbar-main .nav-link { color: rgba(255,255,255,0.85) !important; font-weight: 500; padding: 0.5rem 1rem !important; border-radius: 6px; transition: all 0.2s; font-size: 0.92rem; }
        .navbar-main .nav-link:hover, .navbar-main .nav-link.active { color: #fff !important; background: rgba(255,255,255,0.12); }
        .navbar-main .btn-login { background: var(--secondary); color: #fff !important; padding: 0.4rem 1.2rem !important; border-radius: 25px; font-weight: 600; font-size: 0.85rem; }
        .navbar-main .btn-login:hover { background: var(--secondary-light); }
        .navbar-toggler { border: 1px solid rgba(255,255,255,0.3); }
        .navbar-toggler-icon { background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255%2C 255%2C 255%2C 0.75%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e"); }

        /* Top bar */
        .top-bar { background: var(--primary-dark); padding: 0.4rem 0; font-size: 0.8rem; color: rgba(255,255,255,0.8); }
        .top-bar a { color: var(--secondary-light); text-decoration: none; }
        .top-bar a:hover { color: #fff; }

        /* Hero Swiper */
        .hero-swiper { height: 100vh; min-height: 600px; }
        .hero-slide {
            position: relative;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
        }
        .hero-slide::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(15,35,71,0.85) 0%, rgba(26,58,110,0.6) 100%);
        }
        .hero-content { position: relative; z-index: 2; }
        .hero-content .badge-hero {
            background: var(--secondary);
            color: #fff;
            font-size: 0.75rem;
            padding: 0.4rem 1rem;
            border-radius: 25px;
            letter-spacing: 1px;
            font-weight: 600;
        }
        .hero-content h1 { font-size: clamp(2rem, 5vw, 3.5rem); font-weight: 800; color: #fff; line-height: 1.2; }
        .hero-content p { color: rgba(255,255,255,0.85); font-size: 1.1rem; }
        .btn-hero-primary { background: var(--secondary); border: none; color: #fff; padding: 0.8rem 2rem; border-radius: 50px; font-weight: 600; transition: all 0.3s; }
        .btn-hero-primary:hover { background: var(--secondary-light); transform: translateY(-2px); box-shadow: 0 8px 25px rgba(200,151,58,0.4); color: #fff; }
        .btn-hero-outline { border: 2px solid rgba(255,255,255,0.6); color: #fff; padding: 0.8rem 2rem; border-radius: 50px; font-weight: 600; transition: all 0.3s; }
        .btn-hero-outline:hover { background: rgba(255,255,255,0.15); color: #fff; transform: translateY(-2px); }
        .swiper-pagination-bullet { background: rgba(255,255,255,0.5); }
        .swiper-pagination-bullet-active { background: var(--secondary); width: 24px; border-radius: 3px; }

        /* Floating Info Strip */
        .info-strip {
            background: #fff;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.1);
            margin-top: -60px;
            position: relative;
            z-index: 10;
            border-radius: 16px 16px 0 0;
            padding: 1.5rem 2rem;
        }
        .info-strip .strip-item { text-align: center; padding: 0.5rem; }
        .info-strip .strip-icon { width: 48px; height: 48px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.5rem; color: #fff; font-size: 1.2rem; }
        .info-strip .strip-label { font-size: 0.75rem; color: var(--text-muted); font-weight: 500; }
        .info-strip .strip-value { font-size: 0.9rem; font-weight: 700; color: var(--primary); }

        /* Section Common */
        section { padding: 80px 0; }
        .section-badge { display: inline-block; background: rgba(26,58,110,0.1); color: var(--primary); font-size: 0.78rem; font-weight: 700; padding: 0.4rem 1.2rem; border-radius: 25px; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 0.8rem; }
        .section-title { font-size: clamp(1.6rem, 3vw, 2.2rem); font-weight: 800; color: var(--primary); margin-bottom: 1rem; }
        .section-divider { width: 60px; height: 4px; background: linear-gradient(90deg, var(--secondary), var(--secondary-light)); border-radius: 2px; margin: 0 auto 1.5rem; }
        .section-divider.left { margin: 0 0 1.5rem; }

        /* Layanan Cards */
        .service-card {
            background: #fff;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            transition: all 0.3s;
            border: 1px solid rgba(0,0,0,0.05);
            height: 100%;
        }
        .service-card:hover { transform: translateY(-8px); box-shadow: 0 15px 40px rgba(26,58,110,0.12); }
        .service-card .icon-wrap { width: 70px; height: 70px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; margin-bottom: 1.2rem; }
        .service-card h4 { font-weight: 700; color: var(--primary); font-size: 1.1rem; margin-bottom: 0.8rem; }
        .service-card p { color: var(--text-muted); font-size: 0.9rem; line-height: 1.7; }
        .service-card ul { list-style: none; padding: 0; margin: 1rem 0 0; }
        .service-card ul li { font-size: 0.85rem; color: var(--text-muted); padding: 0.3rem 0; display: flex; align-items: center; gap: 0.5rem; }
        .service-card ul li i { color: var(--secondary); font-size: 0.8rem; }

        /* Tentang Kami */
        .about-section { background: var(--light-bg); }
        .about-img-wrap { position: relative; }
        .about-img-wrap img { border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.15); }
        .about-badge-float {
            position: absolute;
            bottom: -20px;
            right: -20px;
            background: var(--secondary);
            color: #fff;
            padding: 1.2rem 1.5rem;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(200,151,58,0.4);
        }
        .about-badge-float .num { font-size: 2rem; font-weight: 800; line-height: 1; }
        .about-badge-float .lbl { font-size: 0.75rem; font-weight: 500; opacity: 0.9; }
        .stat-item .num { font-size: 2.2rem; font-weight: 800; color: var(--primary); }
        .stat-item .lbl { font-size: 0.85rem; color: var(--text-muted); }

        /* Suku Bunga */
        .rate-card { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
        .rate-card .rate-header { background: var(--primary); color: #fff; padding: 1.2rem 1.5rem; }
        .rate-card .rate-header h5 { font-weight: 700; margin: 0; }
        .rate-table th { background: var(--light-bg); color: var(--primary); font-weight: 600; font-size: 0.85rem; border: none; }
        .rate-table td { font-size: 0.9rem; border-color: #f0f0f0; vertical-align: middle; }
        .rate-percentage { font-size: 1.3rem; font-weight: 800; color: var(--secondary); }

        /* News Cards */
        .news-card { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.06); transition: all 0.3s; height: 100%; }
        .news-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .news-card img { width: 100%; height: 200px; object-fit: cover; }
        .news-card-body { padding: 1.5rem; }
        .news-badge { display: inline-block; font-size: 0.7rem; font-weight: 700; padding: 0.2rem 0.8rem; border-radius: 25px; text-transform: uppercase; margin-bottom: 0.8rem; }
        .news-card h5 { font-weight: 700; font-size: 1rem; color: var(--primary); line-height: 1.4; margin-bottom: 0.6rem; }
        .news-card p { font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; }
        .news-meta { font-size: 0.78rem; color: var(--text-muted); }

        /* Testimonial */
        .testi-section { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); }
        .testi-card { background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 20px; padding: 2rem; color: #fff; height: 100%; }
        .testi-card .stars { color: #ffd700; }
        .testi-card p { font-size: 0.95rem; line-height: 1.8; opacity: 0.9; font-style: italic; }
        .testi-card .author img { width: 48px; height: 48px; border-radius: 50%; object-fit: cover; border: 2px solid var(--secondary); }
        .testi-card .author-name { font-weight: 700; }
        .testi-card .author-pos { font-size: 0.8rem; opacity: 0.7; }

        /* FAQ */
        .faq-section { background: var(--light-bg); }
        .accordion-button { font-weight: 600; color: var(--primary); background: #fff; }
        .accordion-button:not(.collapsed) { background: var(--primary); color: #fff; box-shadow: none; }
        .accordion-button:not(.collapsed)::after { filter: brightness(10); }
        .accordion-item { border: 1px solid #e9ecef; border-radius: 12px !important; margin-bottom: 0.8rem; overflow: hidden; }
        .accordion-body { font-size: 0.9rem; line-height: 1.8; color: var(--text-muted); }

        /* Galeri */
        .gallery-item { position: relative; border-radius: 12px; overflow: hidden; aspect-ratio: 1; cursor: pointer; }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s; }
        .gallery-item:hover img { transform: scale(1.08); }
        .gallery-item .overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(26,58,110,0.7) 0%, transparent 60%); opacity: 0; transition: opacity 0.3s; display: flex; align-items: flex-end; padding: 1rem; }
        .gallery-item:hover .overlay { opacity: 1; }
        .gallery-item .overlay span { color: #fff; font-weight: 600; font-size: 0.9rem; }

        /* Mitra */
        .mitra-section { background: #fff; padding: 50px 0; }
        .mitra-logo { filter: grayscale(100%); opacity: 0.6; transition: all 0.3s; height: 50px; object-fit: contain; }
        .mitra-logo:hover { filter: none; opacity: 1; }
        .trust-badge { background: var(--light-bg); border-radius: 12px; padding: 1.5rem; text-align: center; transition: all 0.3s; }
        .trust-badge:hover { background: var(--primary); color: #fff; }
        .trust-badge:hover p, .trust-badge:hover small { color: rgba(255,255,255,0.8) !important; }
        .trust-badge i { font-size: 2.5rem; color: var(--secondary); margin-bottom: 0.5rem; }
        .trust-badge p { font-weight: 700; color: var(--primary); margin: 0.3rem 0 0; font-size: 0.9rem; }

        /* Kontak */
        .contact-section { background: var(--primary); color: #fff; }
        .contact-form-wrap { background: #fff; border-radius: 20px; padding: 2.5rem; }
        .contact-form-wrap .form-control, .contact-form-wrap .form-select {
            border: 1.5px solid #e9ecef; border-radius: 10px; padding: 0.75rem 1rem; font-size: 0.9rem;
            transition: all 0.2s;
        }
        .contact-form-wrap .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(26,58,110,0.1); }
        .contact-info-item { display: flex; gap: 1rem; margin-bottom: 1.5rem; }
        .contact-info-item .icon { width: 50px; height: 50px; background: rgba(255,255,255,0.12); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.2rem; color: var(--secondary-light); }
        .contact-info-item .text h6 { color: #fff; font-weight: 600; margin-bottom: 0.2rem; }
        .contact-info-item .text p { color: rgba(255,255,255,0.7); font-size: 0.9rem; margin: 0; }

        /* Footer */
        .footer-main { background: var(--primary-dark); color: rgba(255,255,255,0.8); padding: 60px 0 0; }
        .footer-brand .brand-text { font-size: 1.4rem; font-weight: 800; color: #fff; }
        .footer-brand p { font-size: 0.88rem; line-height: 1.7; margin-top: 1rem; }
        .footer-title { color: #fff; font-weight: 700; font-size: 1rem; margin-bottom: 1.2rem; position: relative; padding-bottom: 0.8rem; }
        .footer-title::after { content: ''; position: absolute; bottom: 0; left: 0; width: 40px; height: 3px; background: var(--secondary); border-radius: 2px; }
        .footer-links { list-style: none; padding: 0; }
        .footer-links li { margin-bottom: 0.6rem; }
        .footer-links a { color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.88rem; transition: all 0.2s; display: flex; align-items: center; gap: 0.5rem; }
        .footer-links a:hover { color: var(--secondary-light); padding-left: 4px; }
        .footer-links a i { font-size: 0.7rem; color: var(--secondary); }
        .footer-social a { width: 38px; height: 38px; background: rgba(255,255,255,0.1); border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; color: rgba(255,255,255,0.7); text-decoration: none; transition: all 0.2s; font-size: 0.9rem; }
        .footer-social a:hover { background: var(--secondary); color: #fff; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding: 1.2rem 0; margin-top: 3rem; font-size: 0.82rem; }
        .ojk-badge { background: rgba(255,255,255,0.08); border-radius: 10px; padding: 0.6rem 1rem; font-size: 0.78rem; display: inline-block; }

        /* Btn primary */
        .btn-primary-custom { background: var(--secondary); border: none; color: #fff; padding: 0.75rem 2rem; border-radius: 50px; font-weight: 600; transition: all 0.3s; }
        .btn-primary-custom:hover { background: var(--secondary-light); transform: translateY(-2px); box-shadow: 0 8px 20px rgba(200,151,58,0.3); color: #fff; }
        .btn-outline-custom { border: 2px solid var(--primary); color: var(--primary); background: transparent; padding: 0.7rem 1.8rem; border-radius: 50px; font-weight: 600; transition: all 0.3s; }
        .btn-outline-custom:hover { background: var(--primary); color: #fff; }

        /* Back to top */
        .back-to-top { position: fixed; bottom: 30px; right: 30px; width: 45px; height: 45px; background: var(--primary); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; opacity: 0; transition: all 0.3s; z-index: 999; box-shadow: 0 4px 15px rgba(26,58,110,0.3); }
        .back-to-top.show { opacity: 1; }
        .back-to-top:hover { background: var(--secondary); color: #fff; transform: translateY(-3px); }

        @media (max-width: 768px) {
            section { padding: 60px 0; }
            .hero-swiper { height: 100svh; }
            .info-strip { margin-top: 0; border-radius: 0; }
        }
    </style>
    @yield('styles')
</head>
<body>

<!-- Top Bar -->
<div class="top-bar d-none d-md-block">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex gap-4">
                <span><i class="fas fa-phone me-1"></i> <a href="tel:{{ \App\Models\Setting::get('phone','') }}">{{ \App\Models\Setting::get('phone', '(021) 000-0000') }}</a></span>
                <span><i class="fas fa-envelope me-1"></i> <a href="mailto:{{ \App\Models\Setting::get('email','') }}">{{ \App\Models\Setting::get('email', 'info@bprdan.co.id') }}</a></span>
            </div>
            <div class="d-flex gap-3">
                @if(\App\Models\Setting::get('office_hours'))
                    <span><i class="far fa-clock me-1"></i> {{ \App\Models\Setting::get('office_hours') }}</span>
                @endif
                @if(\App\Models\Setting::get('ojk_number'))
                    <span class="text-warning"><i class="fas fa-shield-alt me-1"></i> Terdaftar & Diawasi OJK</span>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-main navbar-expand-lg sticky-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            @if(\App\Models\Setting::get('site_logo'))
                <img src="{{ asset('storage/'.\App\Models\Setting::get('site_logo')) }}" alt="Logo BPR DAN">
            @else
                <div style="width:45px;height:45px;background:var(--secondary);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:900;color:#fff;">D</div>
            @endif
            <div>
                <div class="brand-text">{{ \App\Models\Setting::get('site_name', 'BPR DAN') }}</div>
                <div class="brand-sub">Bank Perkreditan Rakyat</div>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto align-items-center gap-1">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#beranda">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#produk">Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#suku-bunga">Suku Bunga</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('news') }}">Berita</a></li>
                <li class="nav-item"><a class="nav-link btn-login" href="{{ route('home') }}#kontak">Hubungi Kami</a></li>
            </ul>
        </div>
    </div>
</nav>

@yield('content')

<!-- Footer -->
<footer class="footer-main">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand">
                    <div class="brand-text">{{ \App\Models\Setting::get('site_name', 'BPR DAN') }}</div>
                    <p>{{ \App\Models\Setting::get('site_description', 'Bank Perkreditan Rakyat yang terpercaya, melayani kebutuhan finansial masyarakat dengan profesional dan amanah.') }}</p>
                    <div class="footer-social d-flex gap-2 mt-3">
                        @if(\App\Models\Setting::get('facebook'))<a href="{{ \App\Models\Setting::get('facebook') }}" target="_blank"><i class="fab fa-facebook-f"></i></a>@endif
                        @if(\App\Models\Setting::get('instagram'))<a href="{{ \App\Models\Setting::get('instagram') }}" target="_blank"><i class="fab fa-instagram"></i></a>@endif
                        @if(\App\Models\Setting::get('twitter'))<a href="{{ \App\Models\Setting::get('twitter') }}" target="_blank"><i class="fab fa-twitter"></i></a>@endif
                        @if(\App\Models\Setting::get('youtube'))<a href="{{ \App\Models\Setting::get('youtube') }}" target="_blank"><i class="fab fa-youtube"></i></a>@endif
                        @if(\App\Models\Setting::get('tiktok'))<a href="{{ \App\Models\Setting::get('tiktok') }}" target="_blank"><i class="fab fa-tiktok"></i></a>@endif
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-title">Navigasi</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}#beranda"><i class="fas fa-chevron-right"></i> Beranda</a></li>
                    <li><a href="{{ route('home') }}#tentang"><i class="fas fa-chevron-right"></i> Tentang Kami</a></li>
                    <li><a href="{{ route('home') }}#produk"><i class="fas fa-chevron-right"></i> Produk</a></li>
                    <li><a href="{{ route('home') }}#suku-bunga"><i class="fas fa-chevron-right"></i> Suku Bunga</a></li>
                    <li><a href="{{ route('news') }}"><i class="fas fa-chevron-right"></i> Berita</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-title">Produk Kami</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}#produk"><i class="fas fa-chevron-right"></i> Tabungan</a></li>
                    <li><a href="{{ route('home') }}#produk"><i class="fas fa-chevron-right"></i> Deposito</a></li>
                    <li><a href="{{ route('home') }}#produk"><i class="fas fa-chevron-right"></i> Kredit</a></li>
                    <li><a href="{{ route('home') }}#suku-bunga"><i class="fas fa-chevron-right"></i> Suku Bunga</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-title">Kontak</h6>
                <ul class="footer-links">
                    @if(\App\Models\Setting::get('address'))
                    <li><a href="#"><i class="fas fa-map-marker-alt"></i> {{ \App\Models\Setting::get('address') }}</a></li>
                    @endif
                    @if(\App\Models\Setting::get('phone'))
                    <li><a href="tel:{{ \App\Models\Setting::get('phone') }}"><i class="fas fa-phone"></i> {{ \App\Models\Setting::get('phone') }}</a></li>
                    @endif
                    @if(\App\Models\Setting::get('whatsapp'))
                    <li><a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp') }}" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp</a></li>
                    @endif
                    @if(\App\Models\Setting::get('email'))
                    <li><a href="mailto:{{ \App\Models\Setting::get('email') }}"><i class="fas fa-envelope"></i> {{ \App\Models\Setting::get('email') }}</a></li>
                    @endif
                    @if(\App\Models\Setting::get('office_hours'))
                    <li><a href="#"><i class="far fa-clock"></i> {{ \App\Models\Setting::get('office_hours') }}</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <span>&copy; {{ date('Y') }} {{ \App\Models\Setting::get('site_name', 'BPR DAN') }}. Hak cipta dilindungi.</span>
                <div class="d-flex gap-3 align-items-center">
                    @if(\App\Models\Setting::get('ojk_number'))
                    <span class="ojk-badge"><i class="fas fa-shield-alt text-warning me-1"></i> Terdaftar OJK: {{ \App\Models\Setting::get('ojk_number') }}</span>
                    @endif
                    <span class="ojk-badge"><i class="fas fa-university text-warning me-1"></i> Anggota LPS</span>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top -->
<a href="#" class="back-to-top" id="backToTop"><i class="fas fa-chevron-up"></i></a>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({ duration: 700, once: true, offset: 60 });

    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const nav = document.getElementById('mainNav');
        if (window.scrollY > 50) nav.classList.add('scrolled');
        else nav.classList.remove('scrolled');
        const btn = document.getElementById('backToTop');
        if (window.scrollY > 300) btn.classList.add('show');
        else btn.classList.remove('show');
    });

    // Back to top smooth
    document.getElementById('backToTop').addEventListener('click', e => {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const target = document.querySelector(a.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
</script>
@yield('scripts')
</body>
</html>
