<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GIS Lansia — @yield('title', 'Dashboard')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    
    {{-- Bootstrap 5 CDN --}}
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
            
            --sidebar-bg: #f8fafc;
            --sidebar-hover: #f1f5f9;
            --sidebar-active: #dcfce7;
            --sidebar-text: #475569;
            --sidebar-active-text: #166534;
            
            --topbar-bg: #ffffff;
            --body-bg: #f8fafc;
            --card-bg: #ffffff;
            
            --border: #e2e8f0;
            --border-light: #f1f5f9;
            
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            
            --shadow: 0 1px 3px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 25px -3px rgba(0,0,0,0.1);
            
            --success-bg: #dcfce7;
            --success-border: #86efac;
            --success-text: #166534;
            
            --danger-bg: #fee2e2;
            --danger-border: #fca5a5;
            --danger-text: #b91c1c;
        }

        /* ===== BASE STYLES ===== */
        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--body-bg);
            color: var(--text-primary);
            margin: 0;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        a { color: var(--primary); text-decoration: none; transition: color 0.2s ease; }
        a:hover { color: var(--primary-hover); }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            padding: 1.25rem 1.25rem;
            border-bottom: 1px solid var(--border);
            min-height: 80px;
            display: flex;
            align-items: center;
        }

        .logo {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.85rem;
            text-decoration: none;
            width: 100%;
        }

        /* ===== LOGO IMAGE STYLES ===== */
        .logo-img {
            height: 40px;
            width: auto;
            max-width: 140px;
            object-fit: contain;
            transition: transform 0.2s ease;
        }
        
        .logo:hover .logo-img {
            transform: scale(1.02);
        }

        /* Fallback Icon Styles */
        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary), #0d9488);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
            box-shadow: 0 2px 4px rgba(25,135,84,0.3);
            flex-shrink: 0;
        }

        .logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.3;
        }
        
        .logo-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
        }
        
        .logo-subtitle {
            font-size: 0.75rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .sidebar-menu { flex: 1; padding: 0.5rem 0; overflow-y: auto; }

        .menu-section {
            padding: 0.75rem 1.25rem 0.5rem;
            text-transform: uppercase;
            font-size: 0.6875rem;
            font-weight: 700;
            color: var(--text-muted);
            letter-spacing: 0.05em;
        }

        .menu-item {
            padding: 0.75rem 1.25rem;
            color: var(--sidebar-text);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-radius: 10px;
            margin: 0 0.5rem 0.25rem;
            font-size: 0.9375rem;
            font-weight: 500;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .menu-item:hover {
            background: var(--sidebar-hover);
            color: var(--primary);
            border-color: var(--border);
        }

        .menu-item.active {
            background: var(--sidebar-active);
            color: var(--sidebar-active-text);
            border-color: var(--primary-border);
            font-weight: 600;
        }

        .menu-item i {
            width: 1.25rem;
            font-size: 1.125rem;
            text-align: center;
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--border);
            margin-top: auto;
            background: var(--sidebar-bg);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: white;
            font-size: 0.875rem;
            margin-right: 0.75rem;
            box-shadow: 0 2px 4px rgba(25,135,84,0.3);
            flex-shrink: 0;
        }

        .user-info { margin-bottom: 1rem; overflow: hidden; }
        .user-name { font-weight: 600; color: var(--text-primary); margin-bottom: 0.25rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-role { font-size: 0.75rem; color: var(--text-secondary); }

        .btn-logout {
            width: 100%;
            padding: 0.75rem;
            background: white;
            border: 1px solid var(--border);
            color: var(--text-primary);
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-logout:hover {
            background: var(--danger-bg);
            border-color: var(--danger-border);
            color: var(--danger-text);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            background: var(--body-bg);
        }

        .topbar {
            background: var(--topbar-bg);
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .hamburger {
            background: white;
            border: 1px solid var(--border);
            color: var(--text-primary);
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 8px;
            transition: all 0.2s;
            display: none;
            width: 40px;
            height: 40px;
        }

        .hamburger:hover {
            background: var(--sidebar-hover);
            border-color: var(--primary);
        }

        @media (max-width: 992px) {
            .hamburger { display: flex; align-items: center; justify-content: center; }
            .sidebar { transform: translateX(-100%); box-shadow: var(--shadow-lg); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }

        .page-title {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .content-wrapper {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* ===== CARDS ===== */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: all 0.2s ease;
        }

        .card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
            border-color: var(--primary-border);
        }

        .card-header {
            padding: 1.25rem 1.5rem;
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            font-weight: 600;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-body { padding: 1.5rem; }

        /* ===== TABLES ===== */
        .table {
            margin: 0;
            color: var(--text-primary);
            --bs-table-bg: transparent;
            --bs-table-color: var(--text-primary);
        }

        .table th {
            background: var(--sidebar-bg);
            border: none;
            color: var(--text-secondary);
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem;
            border-bottom: 2px solid var(--border);
        }

        .table td {
            border-color: var(--border);
            padding: 1rem;
            vertical-align: middle;
            color: var(--text-primary);
        }

        .table tbody tr {
            transition: background 0.2s ease;
            border-bottom: 1px solid var(--border-light);
        }

        .table tbody tr:last-child { border-bottom: none; }
        .table tbody tr:hover { background: var(--sidebar-hover); }

        /* ===== FORMS ===== */
        .form-control, .form-select {
            background: white;
            border: 1px solid var(--border);
            color: var(--text-primary);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 0.9375rem;
            transition: all 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            background: white;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-bg);
            color: var(--text-primary);
            outline: none;
        }

        .form-control::placeholder { color: var(--text-muted); }

        .form-label {
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        /* ===== BUTTONS ===== */
        .btn {
            border-radius: 12px;
            padding: 0.625rem 1.25rem;
            font-weight: 500;
            font-size: 0.9375rem;
            border: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 2px 4px rgba(25,135,84,0.3);
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(25,135,84,0.4);
        }

        .btn-primary:active { transform: translateY(0); }

        .btn-success {
            background: #059669;
            color: white;
            box-shadow: 0 2px 4px rgba(5,150,105,0.3);
        }

        .btn-success:hover {
            background: #047857;
            transform: translateY(-1px);
        }

        .btn-outline-secondary {
            background: white;
            color: var(--text-primary);
            border: 1px solid var(--border);
        }

        .btn-outline-secondary:hover {
            background: var(--sidebar-hover);
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .btn-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.8125rem;
            border-radius: 8px;
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        /* ===== ALERTS ===== */
        .alert {
            background: var(--card-bg);
            color: var(--text-primary);
            border: 1px solid var(--border);
            border-radius: 12px;
            border-left: 4px solid var(--primary);
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-success {
            background: var(--success-bg);
            border-color: var(--success-border);
            border-left-color: var(--primary);
            color: var(--success-text);
        }

        .alert-danger {
            background: var(--danger-bg);
            border-color: var(--danger-border);
            border-left-color: #ef4444;
            color: var(--danger-text);
        }

        .alert i { font-size: 1.25rem; }

        .alert .btn-close {
            filter: none;
            opacity: 0.6;
            background: transparent;
            padding: 0.5rem;
        }

        .alert .btn-close:hover { opacity: 1; }

        /* ===== BADGES ===== */
        .badge {
            font-weight: 600;
            padding: 0.35em 0.75em;
            border-radius: 8px;
        }

        .badge.bg-primary {
            background: var(--primary-bg) !important;
            color: var(--primary-hover) !important;
            border: 1px solid var(--primary-border);
        }

        .badge.bg-success {
            background: var(--success-bg) !important;
            color: var(--success-text) !important;
            border: 1px solid var(--success-border);
        }

        .badge.bg-danger {
            background: var(--danger-bg) !important;
            color: var(--danger-text) !important;
            border: 1px solid var(--danger-border);
        }

        .badge.bg-secondary {
            background: var(--sidebar-bg) !important;
            color: var(--text-secondary) !important;
            border: 1px solid var(--border);
        }

        /* ===== TEXT UTILITIES ===== */
        .text-muted { color: var(--text-muted) !important; }
        .text-secondary { color: var(--text-secondary) !important; }
        .text-primary { color: var(--primary) !important; }
        .fw-semibold { font-weight: 600 !important; }
        .fw-bold { font-weight: 700 !important; }

        /* ===== ICONS ===== */
        i, .bi, svg {
            color: inherit;
            transition: color 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* ===== DIVIDERS & BORDERS ===== */
        hr, .border, .border-top, .border-bottom, .border-start, .border-end {
            border-color: var(--border) !important;
        }

        .border-light { border-color: var(--border-light) !important; }

        /* ===== BACKDROP FOR MOBILE SIDEBAR ===== */
        .sidebar-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.4);
            z-index: 998;
            display: none;
            animation: fadeIn 0.2s ease;
        }

        .sidebar-backdrop.show { display: block; }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: var(--body-bg); }
        ::-webkit-scrollbar-thumb {
            background: var(--text-muted);
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover { background: var(--text-secondary); }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .content-wrapper { padding: 1rem; }
            .page-title { font-size: 1.25rem; }
            .topbar { padding: 0.75rem 1rem; }
        }

        /* ===== ANIMATIONS ===== */
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-in { animation: slideIn 0.3s ease forwards; }
    </style>

    @stack('styles')
</head>
<body>

<!-- MOBILE MENU TOGGLE -->
<button class="hamburger d-lg-none position-fixed start-0 top-0 z-40 m-3" onclick="toggleSidebar()" aria-label="Toggle menu">
    <i class="bi bi-list"></i>
</button>

<!-- BACKDROP FOR MOBILE -->
<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<div class="sidebar d-lg-block" id="sidebar">
    <div class="sidebar-header">
        <!-- LOGO SECTION -->
        <a href="{{ route('dashboard') }}" class="logo">
            @php
                // Cek apakah file logo ada di public/img/logo.png
                $logoPath = 'images/FREAKY HAMP.jpg';
                $hasLogo = file_exists(public_path($logoPath));
            @endphp

            @if($hasLogo)
                {{-- TAMPILKAN LOGO GAMBAR JIKA ADA --}}
                <img src="{{ asset($logoPath) }}" alt="Logo GIS Lansia" class="logo-img">
            @else
                {{-- TAMPILKAN ICON DEFAULT JIKA LOGO BELUM ADA --}}
                <div class="logo-icon">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>
            @endif

            <div class="logo-text">
                <span class="logo-title">GIS Lansia</span>
                <span class="logo-subtitle">Lombok Tengah</span>
            </div>
        </a>
    </div>

    <div class="sidebar-menu">
        <div class="menu-section">Dashboard</div>
        <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <div class="menu-section">Data</div>
        <a href="{{ route('lansias.index') }}" class="menu-item {{ request()->routeIs('lansias*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            Data Lansia
        </a>

        @role('admin')
        <div class="menu-section">Admin</div>
        <a href="{{ route('users.index') }}" class="menu-item {{ request()->routeIs('users*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i>
            Pengguna
        </a>
        <a href="{{ route('roles.index') }}" class="menu-item {{ request()->routeIs('roles*') ? 'active' : '' }}">
            <i class="bi bi-shield-lock-fill"></i>
            Peran
        </a>
        @endrole
    </div>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center mb-3">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div style="min-width: 0;">
                <div class="user-name" style="color: #0f172a !important; font-weight: 700;">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->getRoleNames()->first() ?? 'User' }}</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-logout">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </button>
        </form>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center">
            <h1 class="page-title mb-0">
                <i class="bi bi-@yield('icon', 'house') me-2 text-primary"></i>
                @yield('title', 'Dashboard')
            </h1>
        </div>
        <div class="d-flex align-items-center gap-2">
            {{-- Notification Bell --}}
            <div class="position-relative">
                <button class="btn btn-icon btn-outline-secondary" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell"></i>
                    @if(auth()->user()->unreadNotifications->count() > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ auth()->user()->unreadNotifications->count() }}
                            <span class="visually-hidden">unread notifications</span>
                        </span>
                    @endif
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg" style="min-width: 350px; max-height: 400px; overflow-y: auto;">
                    @forelse(auth()->user()->unreadNotifications as $notification)
                        <li>
                            <a class="dropdown-item p-3 text-decoration-none" href="{{ route('lansias.show', $notification->data['lansia_uuid']) }}">
                                <div class="d-flex gap-3">
                                    <div class="flex-shrink-0">
                                        <i class="bi bi-person-plus-fill text-primary" style="font-size: 1.5rem;"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ $notification->data['lansia_nama'] }}</h6>
                                        <small class="text-muted mb-1">{{ $notification->data['message'] }}</small>
                                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                    @empty
                        <li><span class="dropdown-item text-center text-muted py-3">Tidak ada notifikasi baru</span></li>
                    @endforelse
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-center py-2 fw-semibold text-primary" href="#">
                            Lihat semua notifikasi
                        </a>
                    </li>
                </ul>
            </div>

            <span class="badge bg-primary">
                {{ auth()->user()->getRoleNames()->first() ?? 'User' }}
            </span>
        </div>
    </div>

    <div class="content-wrapper">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show animate-in" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show animate-in" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ session('error') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show animate-in" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

<script>
// ===== SIDEBAR TOGGLE FOR MOBILE =====
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    
    sidebar.classList.toggle('open');
    backdrop.classList.toggle('show');
    
    // Prevent body scroll when sidebar is open on mobile
    if (window.innerWidth < 992) {
        document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
    }
}

// Close sidebar on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const sidebar = document.getElementById('sidebar');
        if (sidebar.classList.contains('open')) {
            toggleSidebar();
        }
    }
});

// Adjust for resize
window.addEventListener('resize', function() {
    if (window.innerWidth >= 992) {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarBackdrop').classList.remove('show');
        document.body.style.overflow = '';
    }
});
</script>
</body>
</html>