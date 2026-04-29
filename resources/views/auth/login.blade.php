<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — GIS Lansia</title>
    
    {{-- Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        /* ===== LIGHT MODE VARIABLES ===== */
        :root {
            --primary: #198754;
            --primary-hover: #166534;
            --primary-light: #4ade80;
            --primary-bg: #dcfce7;
            --primary-border: #86efac;
            
            --body-bg: #f8fafc;
            --card-bg: #ffffff;
            --border: #e2e8f0;
            --border-light: #f1f5f9;
            
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            
            --shadow: 0 4px 14px rgba(0,0,0,0.08);
            --shadow-lg: 0 20px 40px rgba(0,0,0,0.12);
            
            --banner-gradient-start: #198754;
            --banner-gradient-end: #0d9488;
            --banner-text: #ffffff;
            --banner-overlay: rgba(255,255,255,0.15);
        }

        /* ===== BASE ===== */
        * { box-sizing: border-box; }
        
        body {
            background: var(--body-bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: var(--text-primary);
            padding: 20px;
            -webkit-font-smoothing: antialiased;
        }

        .login-wrapper {
            width: 100%;
            max-width: 960px;
        }

        .login-box {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            box-shadow: var(--shadow-lg);
            transition: box-shadow 0.3s ease;
        }

        .login-box:hover {
            box-shadow: var(--shadow-lg);
        }

        /* ===== BANNER (LEFT SIDE) ===== */
        .login-banner {
            background: linear-gradient(145deg, var(--banner-gradient-start), var(--banner-gradient-end));
            padding: 40px 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            flex: 1;
            position: relative;
            overflow: hidden;
            color: var(--banner-text);
        }

        .login-banner::before {
            content: '';
            position: absolute;
            width: 280px; height: 280px;
            background: var(--banner-overlay);
            border-radius: 50%;
            top: -60px; right: -60px;
            animation: float 8s ease-in-out infinite;
        }

        .login-banner::after {
            content: '';
            position: absolute;
            width: 180px; height: 180px;
            background: var(--banner-overlay);
            border-radius: 50%;
            bottom: -40px; left: -40px;
            animation: float 10s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .banner-content {
            position: relative;
            z-index: 1;
            width: 100%;
        }

        /* ===== LOGO PLACEHOLDER ===== */
        .logo-wrapper {
            width: 72px;
            height: 72px;
            background: rgba(255,255,255,0.25);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            backdrop-filter: blur(4px);
            border: 2px solid rgba(255,255,255,0.3);
            transition: transform 0.2s ease;
        }

        .logo-wrapper:hover {
            transform: scale(1.05);
        }

        .logo-wrapper img {
            max-width: 48px;
            max-height: 48px;
            object-fit: contain;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.15));
        }

        .logo-wrapper i {
            font-size: 28px;
            color: white;
        }

        .banner-title {
            color: #fff;
            font-weight: 700;
            font-size: 24px;
            margin-bottom: 8px;
            letter-spacing: -0.3px;
        }

        .banner-subtitle {
            color: rgba(255,255,255,0.9);
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
            opacity: 0.95;
        }

        .banner-tagline {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,0.2);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            margin-top: 16px;
            font-weight: 500;
        }

        /* ===== FORM AREA (RIGHT SIDE) ===== */
        .login-form-area {
            padding: 40px 36px;
            flex: 1;
            background: var(--card-bg);
        }

        .form-title {
            color: var(--text-primary);
            font-weight: 700;
            font-size: 22px;
            margin-bottom: 4px;
        }

        .form-subtitle {
            color: var(--text-secondary);
            font-size: 14px;
            margin-bottom: 28px;
        }

        /* ===== FORM INPUTS ===== */
        .form-label {
            color: var(--text-primary);
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
        }

        .form-control {
            background: white;
            border: 1px solid var(--border);
            color: var(--text-primary);
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 14px;
            transition: all 0.2s ease;
            width: 100%;
        }

        .form-control:focus {
            background: white;
            border-color: var(--primary);
            color: var(--text-primary);
            box-shadow: 0 0 0 4px var(--primary-bg);
            outline: none;
        }

        .form-control::placeholder {
            color: var(--text-muted);
        }

        /* ===== INPUT GROUP ===== */
        .input-group {
            display: flex;
            align-items: stretch;
        }

        .input-group-text {
            background: var(--sidebar-bg);
            border: 1px solid var(--border);
            border-right: none;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            padding: 0 14px;
            border-radius: 10px 0 0 10px;
            font-size: 16px;
            transition: border-color 0.2s ease;
        }

        .input-group .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }

        .input-group:focus-within .input-group-text {
            border-color: var(--primary);
            color: var(--primary);
        }

        /* ===== REMEMBER & LINKS ===== */
        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            border: 1px solid var(--border);
            cursor: pointer;
            accent-color: var(--primary);
        }

        .form-check-label {
            color: var(--text-secondary);
            font-size: 13px;
            cursor: pointer;
            margin: 0;
            user-select: none;
        }

        .forgot-link {
            color: var(--primary);
            font-size: 13px;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .forgot-link:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }

        /* ===== BUTTON ===== */
        .btn-login {
            background: var(--primary);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-weight: 600;
            font-size: 14px;
            padding: 12px 20px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(25,135,84,0.3);
        }

        .btn-login:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(25,135,84,0.4);
            color: #fff;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login i {
            font-size: 16px;
        }

        /* ===== ALERT / ERROR ===== */
        .alert-error {
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: slideIn 0.3s ease;
        }

        .alert-error i {
            font-size: 16px;
            flex-shrink: 0;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ===== FOOTER ===== */
        .login-footer {
            text-align: center;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--border-light);
        }

        .login-footer p {
            color: var(--text-muted);
            font-size: 12px;
            margin: 0;
        }

        .login-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .login-box {
                flex-direction: column;
                border-radius: 16px;
            }

            .login-banner {
                padding: 32px 24px;
                min-height: auto;
                text-align: center;
                align-items: center;
            }

            .banner-content {
                max-width: 100%;
            }

            .login-form-area {
                padding: 32px 24px;
            }

            .logo-wrapper {
                margin: 0 auto 16px;
            }

            .banner-title {
                text-align: center;
            }

            .banner-subtitle {
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            body { padding: 12px; }
            .login-form-area, .login-banner { padding: 24px 20px; }
            .form-title { font-size: 20px; }
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-in {
            animation: fadeIn 0.4s ease forwards;
        }

        .animate-delay-1 { animation-delay: 0.1s; }
        .animate-delay-2 { animation-delay: 0.2s; }
        .animate-delay-3 { animation-delay: 0.3s; }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-box animate-in">

        {{-- Banner Kiri - Light Mode --}}
        <div class="login-banner d-none d-md-flex">
            <div class="banner-content">
                
                {{-- 🖼️ LOGO PLACEHOLDER --}}
                {{-- Ganti src dengan path logo Anda: asset('images/logo.png') --}}
                <div class="logo-wrapper">
                    {{-- Opsi 1: Jika punya file logo --}}
                    <img src="{{ asset('images/download (42).jpg') }}" alt="Logo GIS Lansia"> 
                    
                    {{-- Opsi 2: Fallback icon (jika belum ada logo) --}}
                    <!-- <i class="bi bi-geo-alt-fill"></i> -->
                </div>

                <h2 class="banner-title">GIS Lansia</h2>
                <p class="banner-subtitle">
                    Sistem Informasi Geografis<br>
                    Monitoring Lansia<br>
                    Kabupaten Lombok Tengah
                </p>
                
                <div class="banner-tagline">
                    <i class="bi bi-shield-check"></i>
                    Aman & Terpercaya
                </div>
            </div>
        </div>

        {{-- Form Kanan --}}
        <div class="login-form-area">
            <h4 class="form-title animate-in">Selamat datang 👋</h4>
            <p class="form-subtitle animate-in animate-delay-1">
                Masuk ke akun Anda untuk melanjutkan.
            </p>

            {{-- Error Messages --}}
            @if($errors->any())
            <div class="alert-error animate-in animate-delay-2">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            {{-- Success Message (opsional) --}}
            @if(session('status'))
            <div class="alert alert-success animate-in animate-delay-2" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('status') }}
            </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="animate-in animate-delay-3">
                @csrf
                
                {{-- Email Input --}}
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" 
                               name="email" 
                               id="email"
                               class="form-control"
                               placeholder="email@contoh.com"
                               value="{{ old('email') }}" 
                               required 
                               autofocus
                               autocomplete="email">
                    </div>
                </div>

                {{-- Password Input --}}
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" 
                               name="password" 
                               id="password"
                               class="form-control"
                               placeholder="••••••••" 
                               required
                               autocomplete="current-password">
                    </div>
                </div>

                {{-- Remember & Forgot --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" 
                               name="remember" 
                               id="remember" 
                               class="form-check-input"
                               {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember" class="form-check-label">
                            Ingat saya
                        </label>
                    </div>
                    {{-- @if(Route::has('password.request')) --}}
                    {{-- <a href="{{ route('password.request') }}" class="forgot-link">
                        Lupa password?
                    </a> --}}
                    {{-- @endif --}}
                </div>

                {{-- Submit Button --}}
                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Masuk
                </button>
            </form>

            {{-- Footer --}}
            <div class="login-footer">
                <p>
                    © {{ date('Y') }} GIS Lansia Lombok Tengah. 
                    <br class="d-md-none">
                    All rights reserved.
                </p>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- Optional: Auto-focus email field --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const emailInput = document.getElementById('email');
    if (emailInput && !emailInput.value) {
        emailInput.focus();
    }
    
    // Add subtle animation on form interaction
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.closest('.mb-3')?.classList.add('animate-in');
        });
    });
});
</script>

</body>
</html>