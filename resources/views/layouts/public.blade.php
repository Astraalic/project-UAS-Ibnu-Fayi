<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Astra Beach' }} - Portal Wisata Pesisir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0b1120;
            --bg-surface: #111827;
            --border-color: #1f2937;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --accent-ocean: #0ea5e9;
            --accent-sand: #f59e0b;
            --sand-dark: #b45309;
        }
        * {
            box-sizing: border-box;
        }
        body {
            background-color: var(--bg-dark) !important;
            color: var(--text-main) !important;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        a {
            color: var(--accent-ocean) !important;
            text-decoration: none;
        }
        a:hover {
            color: var(--accent-sand) !important;
        }
        .text-sand {
            color: var(--accent-sand) !important;
        }
        .text-ocean {
            color: var(--accent-ocean) !important;
        }
        .bg-surface {
            background-color: var(--bg-surface) !important;
        }
        .bg-dark-custom {
            background-color: var(--bg-dark) !important;
        }
        .border-custom {
            border-color: var(--border-color) !important;
        }
        .btn-sand {
            background-color: var(--accent-sand) !important;
            color: #000 !important;
            border: none !important;
        }
        .btn-sand:hover {
            background-color: var(--sand-dark) !important;
            color: #000 !important;
        }
        .btn-outline-sand {
            color: var(--accent-sand) !important;
            border: 1px solid var(--accent-sand) !important;
            background: transparent !important;
        }
        .btn-outline-sand:hover {
            background-color: var(--accent-sand) !important;
            color: #000 !important;
        }
        .badge-sand {
            background-color: var(--accent-sand) !important;
            color: #000 !important;
        }
        .badge-ocean {
            background-color: var(--accent-ocean) !important;
            color: #fff !important;
        }
        .card {
            background-color: var(--bg-surface) !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-main) !important;
        }
        .form-control, .form-select {
            background-color: #0b1120 !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-main) !important;
        }
        .form-control:focus, .form-select:focus {
            background-color: #0b1120 !important;
            border-color: var(--accent-ocean) !important;
            color: var(--text-main) !important;
            box-shadow: 0 0 0 0.2rem rgba(14, 165, 233, 0.25) !important;
        }
        .form-label {
            color: var(--text-main) !important;
            font-weight: 600;
        }
        .form-control::placeholder {
            color: #6b7280 !important;
        }
        .modal-content {
            background-color: var(--bg-surface) !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-main) !important;
        }
        .modal-header {
            border-bottom: 1px solid var(--border-color) !important;
        }
        .modal-footer {
            border-top: 1px solid var(--border-color) !important;
        }
        .btn-close {
            filter: invert(1) !important;
            opacity: 0.8;
        }
        .shadow-soft {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4) !important;
        }
        .text-muted {
            color: var(--text-muted) !important;
        }
        .alert-success {
            background-color: #14532d !important;
            border: 1px solid #166534 !important;
            color: #bbf7d0 !important;
        }
        .alert-danger {
            background-color: #450a0a !important;
            border: 1px solid #7f1d1d !important;
            color: #fecaca !important;
        }
        .footer-dark {
            background-color: var(--bg-surface) !important;
            border-top: 1px solid var(--border-color) !important;
            color: var(--text-muted) !important;
        }

        /* Navbar Publik */
        .navbar-public {
            background-color: var(--bg-surface) !important;
            border-bottom: 1px solid var(--border-color) !important;
            padding-top: 0.9rem;
            padding-bottom: 0.9rem;
        }
        .navbar-public .navbar-brand {
            font-weight: 700;
            font-size: 1.45rem;
            color: var(--accent-sand) !important;
            letter-spacing: -0.5px;
        }
        .navbar-public .navbar-brand:hover {
            color: var(--accent-ocean) !important;
        }
        .navbar-public .nav-link {
            color: #e5e7eb !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 0.5rem 0.9rem !important;
            border-radius: 6px;
            margin: 0 2px;
        }
        .navbar-public .nav-link:hover, .navbar-public .nav-link:focus {
            color: var(--text-main) !important;
            background: rgba(255, 255, 255, 0.04);
        }
        .navbar-public .nav-link.active {
            color: var(--accent-sand) !important;
            background: rgba(245, 158, 11, 0.12);
        }
        .navbar-public .btn-login {
            background-color: var(--accent-sand) !important;
            color: #000 !important;
            font-weight: 600;
            border: none !important;
            border-radius: 6px;
            padding: 0.55rem 1.25rem;
        }
        .navbar-public .btn-login:hover {
            background-color: var(--sand-dark) !important;
            color: #000 !important;
        }

        .hero-section {
            background: linear-gradient(135deg, var(--bg-dark) 0%, #0f172a 100%) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 16px;
        }
        .section-title {
            color: var(--text-main);
            font-weight: 700;
        }
        .gallery-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            cursor: pointer;
            transition: transform 0.3s;
        }
        .gallery-img:hover {
            transform: scale(1.03);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-public navbar-expand-lg shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('public.beranda') }}">
            <i class="bi bi-water fs-4 me-2"></i> Astra Beach
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="publicNavbar">
            <ul class="navbar-nav ms-auto me-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.beranda') ? 'active' : '' }}"
                       href="{{ route('public.beranda') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.profil') ? 'active' : '' }}"
                       href="{{ route('public.profil') }}">Profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.destinasi') ? 'active' : '' }}"
                       href="{{ route('public.destinasi') }}">Destinasi Wisata</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.galeri') ? 'active' : '' }}"
                       href="{{ route('public.galeri') }}">Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.kontak') ? 'active' : '' }}"
                       href="{{ route('public.kontak') }}">Kontak</a>
                </li>
            </ul>
            <div class="d-flex align-items-center">
                @auth
                    <a href="{{ route('admin.wisata.index') }}" class="btn btn-login btn-sm">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-login btn-sm">
                        <i class="bi bi-person-badge me-1"></i> Login Admin
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="min-vh-100 d-flex flex-column">
    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</main>

<footer class="footer-dark mt-auto py-4">
    <div class="container text-center">
        <p class="mb-1">&copy; {{ date('Y') }} Astra Beach - Portal Wisata Pesisir</p>
        <p class="mb-0 small">NIM: 251011700507 - Rekayasa Web UAS</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>