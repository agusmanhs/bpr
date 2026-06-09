<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | BPR DAN</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Poppins',sans-serif; background:linear-gradient(135deg,#0f2347 0%,#1a3a6e 100%); min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .login-card { background:#fff; border-radius:20px; padding:2.5rem; width:100%; max-width:420px; box-shadow:0 25px 60px rgba(0,0,0,.3); }
        .login-logo { width:70px; height:70px; background:#c8973a; border-radius:16px; display:flex; align-items:center; justify-content:center; font-size:2rem; font-weight:900; color:#fff; margin:0 auto 1rem; }
        .form-control { border:1.5px solid #e9ecef; border-radius:10px; padding:.75rem 1rem; font-size:.9rem; }
        .form-control:focus { border-color:#1a3a6e; box-shadow:0 0 0 3px rgba(26,58,110,.1); }
        .btn-login { background:#1a3a6e; border:none; border-radius:10px; padding:.85rem; font-weight:700; font-size:.95rem; }
        .btn-login:hover { background:#0f2347; }
        .input-group-text { background:#f8f9fa; border:1.5px solid #e9ecef; border-right:none; border-radius:10px 0 0 10px; }
        .form-control.with-icon { border-left:none; border-radius:0 10px 10px 0; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="text-center mb-4">
        <div class="login-logo">D</div>
        <h4 class="fw-800 mb-1" style="color:#1a3a6e;">BPR DAN</h4>
        <p class="text-muted mb-0" style="font-size:.85rem;">Panel Administrasi</p>
    </div>

    @if(session('error'))
    <div class="alert alert-danger border-0 rounded-3 py-2 mb-3" style="font-size:.85rem;">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
    </div>
    @endif

    <form action="{{ route('admin.login.post') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-600" style="font-size:.85rem;">Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-envelope text-muted" style="font-size:.85rem;"></i></span>
                <input type="email" name="email" class="form-control with-icon @error('email') is-invalid @enderror"
                       placeholder="admin@bprdan.co.id" value="{{ old('email') }}" autofocus>
            </div>
            @error('email')<div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="form-label fw-600" style="font-size:.85rem;">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock text-muted" style="font-size:.85rem;"></i></span>
                <input type="password" name="password" class="form-control with-icon" placeholder="••••••••">
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember" style="font-size:.85rem;">Ingat saya</label>
            </div>
        </div>
        <button type="submit" class="btn btn-login btn-primary w-100 text-white">
            <i class="fas fa-sign-in-alt me-2"></i> Masuk
        </button>
    </form>

    <div class="text-center mt-4">
        <a href="{{ route('home') }}" class="text-muted text-decoration-none" style="font-size:.82rem;">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Website
        </a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
