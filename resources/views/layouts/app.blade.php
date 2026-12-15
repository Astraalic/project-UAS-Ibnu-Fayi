<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Astra Beach - Portal & Manajemen Wisata Pantai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0b192c;
            --bg-surface: #112240;
            --border-color: #1e3a5f;
            --text-main: #f8fafc;
            --text-muted: #e2e8f0;
            --accent-cyan: #0ea5e9;
            --accent-teal: #14b8a6;
            --accent-sand: #f59e0b;
        }
        body {
            background-color: #0b192c !important;
            color: #f8fafc !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        a {
            color: #0ea5e9 !important;
            text-decoration: none;
        }
        a:hover {
            color: #14b8a6 !important;
        }
        .navbar {
            background-color: #112240 !important;
            border-bottom: 1px solid #1e3a5f !important;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #0ea5e9 !important;
        }
        .navbar-brand:hover {
            color: #14b8a6 !important;
        }
        .nav-link {
            color: #e2e8f0 !important;
        }
        .nav-link:hover {
            color: #f8fafc !important;
        }
        .btn-ocean {
            background-color: #0ea5e9 !important;
            color: white !important;
            border: none !important;
        }
        .btn-ocean:hover {
            background-color: #14b8a6 !important;
            color: white !important;
        }
        .btn-sand {
            background-color: #f59e0b !important;
            color: white !important;
            border: none !important;
        }
        .btn-sand:hover {
            background-color: #b45309 !important;
            color: white !important;
        }
        .text-ocean {
            color: #0ea5e9 !important;
        }
        .text-sand {
            color: #f59e0b !important;
        }
        .bg-surface {
            background-color: #112240 !important;
        }
        .bg-ocean-dark {
            background-color: #0b192c !important;
        }
        .border-custom {
            border-color: #1e3a5f !important;
        }
        .hero-section {
            background: linear-gradient(135deg, #0b192c 0%, #0f172a 100%) !important;
            border: 1px solid #1e3a5f !important;
        }
        .card {
            background-color: #112240 !important;
            border: 1px solid #1e3a5f !important;
            color: #f8fafc !important;
        }
        .card-header {
            background-color: #112240 !important;
            border-bottom: 1px solid #1e3a5f !important;
            color: #f8fafc !important;
        }
        .card-footer {
            background-color: #112240 !important;
            border-top: 1px solid #1e3a5f !important;
            color: #f8fafc !important;
        }
        .form-control, .form-select {
            background-color: #0f172a !important;
            border: 1px solid #1e3a5f !important;
            color: #f8fafc !important;
        }
        .form-control:focus, .form-select:focus {
            background-color: #0f172a !important;
            border-color: #0ea5e9 !important;
            color: #f8fafc !important;
            box-shadow: 0 0 0 0.2rem rgba(14, 165, 233, 0.25) !important;
        }
        .form-label {
            color: #e2e8f0 !important;
            font-weight: 600;
        }
        .form-control::placeholder {
            color: #94a3b8 !important;
        }
        .table {
            color: #f8fafc !important;
        }
        .table th, .table td {
            border-color: #1e3a5f !important;
        }
        .table-dark, .table-dark > th, .table-dark > td {
            background-color: #112240 !important;
            color: #f8fafc !important;
            border-color: #1e3a5f !important;
        }
        .modal-content {
            background-color: #112240 !important;
            border: 1px solid #1e3a5f !important;
            color: #f8fafc !important;
        }
        .modal-header {
            border-bottom: 1px solid #1e3a5f !important;
            color: #f8fafc !important;
        }
        .modal-footer {
            border-top: 1px solid #1e3a5f !important;
        }
        .btn-close {
            filter: invert(1) !important;
        }
        .badge {
            color: white !important;
        }
        .badge-ocean {
            background-color: #0ea5e9 !important;
        }
        .badge-sand {
            background-color: #f59e0b !important;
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
            background-color: #112240 !important;
            border-top: 1px solid #1e3a5f !important;
            color: #94a3b8 !important;
        }
        .text-muted {
            color: #94a3b8 !important;
        }
        .fw-bold, .font-weight-bold {
            color: #f8fafc !important;
        }
        .text-danger {
            color: #f87171 !important;
        }
        .btn-outline-secondary {
            color: #e2e8f0 !important;
            border-color: #334155 !important;
        }
        .btn-outline-secondary:hover {
            background-color: #334155 !important;
            color: #f8fafc !important;
        }
        .bg-white {
            background-color: #112240 !important;
        }
        .bg-light {
            background-color: #1e293b !important;
        }
        .shadow-sm {
            box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.3) !important;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand text-ocean" href="/">
            <i class="bi bi-water"></i> Astra Beach
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                @if(auth()->guard()->check())
                    <li class="nav-item">
                        <a class="nav-link btn-ocean btn-sm px-3 py-2" href="/admin/wisata">
                            <i class="bi bi-speedometer2"></i> Dashboard Admin
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="/logout" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link text-danger">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link btn-ocean btn-sm px-3 py-2" href="/login">
                            <i class="bi bi-person-badge"></i> Login Admin
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<main class="container min-vh-100 d-flex flex-column">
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

    @yield('content')
</main>

<footer class="footer-dark mt-auto pt-4 pb-3">
    <div class="container text-center">
        <p class="mb-1">&copy; {{ date('Y') }} Astra Beach - Portal & Manajemen Wisata Pantai</p>
        <p class="mb-0 small">NIM: 251011700507 - Rekayasa Web UAS</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
@yield('scripts')
</body>
</html>