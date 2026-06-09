<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | BPR DAN Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary:#1a3a6e; --primary-dark:#0f2347; --secondary:#c8973a; --sidebar-w:260px; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Poppins',sans-serif; background:#f0f2f5; color:#333; }

        /* Sidebar */
        .sidebar {
            width:var(--sidebar-w); height:100vh; background:var(--primary-dark);
            position:fixed; top:0; left:0; z-index:1000; overflow-y:auto;
            transition:transform .3s; display:flex; flex-direction:column;
        }
        .sidebar-brand { padding:1.5rem 1.2rem; border-bottom:1px solid rgba(255,255,255,.08); }
        .sidebar-brand .brand-name { color:#fff; font-weight:800; font-size:1.15rem; }
        .sidebar-brand .brand-sub { color:rgba(255,255,255,.5); font-size:.7rem; letter-spacing:1px; }
        .sidebar-admin { padding:1rem 1.2rem; border-bottom:1px solid rgba(255,255,255,.08); display:flex; align-items:center; gap:.8rem; }
        .sidebar-admin .avatar { width:38px;height:38px;background:var(--secondary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1rem;flex-shrink:0; }
        .sidebar-admin .name { color:#fff; font-weight:600; font-size:.85rem; }
        .sidebar-admin .role { color:rgba(255,255,255,.5); font-size:.72rem; }
        .sidebar-nav { padding:1rem 0; flex:1; }
        .nav-section-label { color:rgba(255,255,255,.35); font-size:.68rem; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; padding:.8rem 1.2rem .3rem; }
        .sidebar-nav .nav-link {
            color:rgba(255,255,255,.65); padding:.65rem 1.2rem; border-radius:0; display:flex; align-items:center;
            gap:.8rem; font-size:.875rem; font-weight:500; transition:all .2s; text-decoration:none; margin:.1rem 0;
        }
        .sidebar-nav .nav-link i { width:20px; text-align:center; font-size:.95rem; }
        .sidebar-nav .nav-link:hover { color:#fff; background:rgba(255,255,255,.08); }
        .sidebar-nav .nav-link.active { color:#fff; background:var(--secondary); border-left:3px solid var(--secondary-light,#e8b86d); }
        .sidebar-nav .nav-link .badge-count { background:rgba(255,255,255,.15); color:#fff; font-size:.65rem; padding:.2rem .5rem; border-radius:10px; margin-left:auto; }
        .sidebar-footer { padding:1rem 1.2rem; border-top:1px solid rgba(255,255,255,.08); }

        /* Main Content */
        .main-content { margin-left:var(--sidebar-w); min-height:100vh; display:flex; flex-direction:column; }

        /* Topbar */
        .admin-topbar {
            background:#fff; padding:.8rem 1.5rem; display:flex; align-items:center;
            justify-content:space-between; box-shadow:0 1px 8px rgba(0,0,0,.08); position:sticky; top:0; z-index:100;
        }
        .page-breadcrumb .page-title { font-size:1.1rem; font-weight:700; color:var(--primary); margin:0; }
        .page-breadcrumb .breadcrumb { margin:0; font-size:.78rem; }

        /* Cards */
        .content-area { padding:1.5rem; flex:1; }
        .admin-card { background:#fff; border-radius:14px; box-shadow:0 2px 12px rgba(0,0,0,.06); overflow:hidden; }
        .admin-card-header { padding:1.1rem 1.5rem; border-bottom:1px solid #f0f0f0; display:flex; align-items:center; justify-content:space-between; }
        .admin-card-header h5 { font-weight:700; color:var(--primary); margin:0; font-size:1rem; }
        .admin-card-body { padding:1.5rem; }

        /* Stat Cards */
        .stat-card { background:#fff; border-radius:14px; padding:1.4rem; box-shadow:0 2px 12px rgba(0,0,0,.06); display:flex; align-items:center; gap:1rem; }
        .stat-card .stat-icon { width:54px;height:54px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;flex-shrink:0; }
        .stat-card .stat-num { font-size:1.8rem; font-weight:800; color:var(--primary); line-height:1; }
        .stat-card .stat-label { font-size:.8rem; color:#888; font-weight:500; margin-top:.2rem; }

        /* Table */
        .table-admin th { background:#f8f9fa; color:var(--primary); font-weight:600; font-size:.82rem; border:none; padding:.9rem 1rem; }
        .table-admin td { padding:.85rem 1rem; font-size:.875rem; vertical-align:middle; border-color:#f0f0f0; }
        .table-admin tr:hover td { background:#fafafa; }

        /* Forms */
        .form-label { font-weight:600; font-size:.85rem; color:#444; margin-bottom:.4rem; }
        .form-control, .form-select {
            border:1.5px solid #e9ecef; border-radius:10px; padding:.7rem 1rem;
            font-size:.9rem; transition:all .2s;
        }
        .form-control:focus, .form-select:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(26,58,110,.1); }
        textarea.form-control { min-height:120px; resize:vertical; }

        /* Buttons */
        .btn-primary { background:var(--primary); border-color:var(--primary); }
        .btn-primary:hover { background:var(--primary-dark); border-color:var(--primary-dark); }
        .btn-warning { background:var(--secondary); border-color:var(--secondary); color:#fff; }
        .btn-warning:hover { background:#b8872a; color:#fff; }
        .btn-sm { font-size:.78rem; padding:.35rem .75rem; border-radius:7px; }

        /* Badges */
        .badge-active { background:#d4edda; color:#155724; font-size:.72rem; padding:.3rem .7rem; border-radius:25px; font-weight:600; }
        .badge-inactive { background:#f8d7da; color:#721c24; font-size:.72rem; padding:.3rem .7rem; border-radius:25px; font-weight:600; }

        /* Alerts */
        .alert { border:none; border-radius:12px; font-size:.875rem; }
        .alert-success { background:#d4edda; color:#155724; }
        .alert-danger  { background:#f8d7da; color:#721c24; }

        /* Mobile */
        @media (max-width:992px) {
            .sidebar { transform:translateX(-100%); }
            .sidebar.open { transform:translateX(0); }
            .main-content { margin-left:0; }
            .sidebar-overlay { position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;display:none; }
            .sidebar-overlay.show { display:block; }
        }
    </style>
    @yield('styles')
</head>
<body>

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-name">BPR DAN</div>
        <div class="brand-sub">Admin Panel</div>
    </div>
    <div class="sidebar-admin">
        <div class="avatar">{{ strtoupper(substr(auth('admin')->user()->name ?? 'A', 0, 1)) }}</div>
        <div>
            <div class="name">{{ auth('admin')->user()->name ?? 'Admin' }}</div>
            <div class="role">Administrator</div>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-label">Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i> Dashboard
        </a>

        <div class="nav-section-label">Konten</div>
        <a href="{{ route('admin.banners.index') }}" class="nav-link {{ request()->routeIs('admin.banners*') ? 'active' : '' }}">
            <i class="fas fa-images"></i> Banner Slider
        </a>
        <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
            <i class="fas fa-box-open"></i> Produk
        </a>
        <a href="{{ route('admin.rates.index') }}" class="nav-link {{ request()->routeIs('admin.rates*') ? 'active' : '' }}">
            <i class="fas fa-percent"></i> Suku Bunga
        </a>
        <a href="{{ route('admin.news.index') }}" class="nav-link {{ request()->routeIs('admin.news*') ? 'active' : '' }}">
            <i class="fas fa-newspaper"></i> Berita & Info
        </a>
        <a href="{{ route('admin.testimonials.index') }}" class="nav-link {{ request()->routeIs('admin.testimonials*') ? 'active' : '' }}">
            <i class="fas fa-quote-left"></i> Testimoni
        </a>
        <a href="{{ route('admin.gallery.index') }}" class="nav-link {{ request()->routeIs('admin.gallery*') ? 'active' : '' }}">
            <i class="fas fa-photo-video"></i> Galeri
        </a>
        <a href="{{ route('admin.faqs.index') }}" class="nav-link {{ request()->routeIs('admin.faqs*') ? 'active' : '' }}">
            <i class="fas fa-question-circle"></i> FAQ
        </a>

        <div class="nav-section-label">Pengunjung</div>
        <a href="{{ route('admin.contacts.index') }}" class="nav-link {{ request()->routeIs('admin.contacts*') ? 'active' : '' }}">
            <i class="fas fa-envelope"></i> Pesan Masuk
            @php $unread = \App\Models\Contact::where('is_read', false)->count(); @endphp
            @if($unread > 0)<span class="badge-count">{{ $unread }}</span>@endif
        </a>

        <div class="nav-section-label">Konfigurasi</div>
        <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
            <i class="fas fa-cog"></i> Pengaturan
        </a>
    </nav>
    <div class="sidebar-footer">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm w-100 text-white" style="background:rgba(255,255,255,.1);border:none;border-radius:8px;font-size:.82rem;">
                <i class="fas fa-sign-out-alt me-2"></i> Keluar
            </button>
        </form>
        <div class="mt-2">
            <a href="{{ route('home') }}" target="_blank" class="text-white-50 text-decoration-none" style="font-size:.75rem;">
                <i class="fas fa-external-link-alt me-1"></i> Lihat Website
            </a>
        </div>
    </div>
</aside>

<!-- Main Content -->
<div class="main-content">
    <!-- Topbar -->
    <div class="admin-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm d-lg-none" onclick="openSidebar()" style="border:none;background:none;font-size:1.3rem;color:var(--primary);">
                <i class="fas fa-bars"></i>
            </button>
            <div class="page-breadcrumb">
                <h6 class="page-title">@yield('page-title', 'Dashboard')</h6>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;font-size:.78rem;">
                <i class="fas fa-globe me-1"></i> Website
            </a>
        </div>
    </div>

    <!-- Content -->
    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('sidebarOverlay').classList.add('show');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('show');
    }
</script>
@yield('scripts')
</body>
</html>
