<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2563EB;
            --secondary: #3B82F6;
            --bg: #F8FAFC;
            --card-bg: #FFFFFF;
            --text: #1E293B;
            --border: #E2E8F0;
            --success: #22C55E;
            --danger: #EF4444;
        }

        body {
            background: var(--bg);
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color: var(--text);
        }

        .navbar-blue {
            background: linear-gradient(135deg, var(--primary) 0%, #1D4ED8 100%) !important;
            box-shadow: 0 2px 12px rgba(37, 99, 235, 0.2);
        }

        .navbar-blue .navbar-brand {
            font-weight: 700;
            font-size: 1.15rem;
            letter-spacing: -0.02em;
            color: #fff;
        }

        .navbar-blue .navbar-brand:hover {
            color: rgba(255, 255, 255, 0.9);
        }

        .navbar-blue .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.5rem 1rem !important;
            border-radius: 0.375rem;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .navbar-blue .nav-link:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #fff !important;
        }

        .navbar-blue .nav-link.active {
            background: rgba(255, 255, 255, 0.18);
            color: #fff !important;
        }

        .navbar-blue .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.3);
        }

        .navbar-blue .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255,255,255,0.85)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .navbar-blue .dropdown-menu {
            border: 1px solid var(--border);
            border-radius: 0.75rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            padding: 0.5rem;
        }

        .navbar-blue .dropdown-item {
            border-radius: 0.5rem;
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
            color: var(--text);
            transition: background 0.15s ease;
        }

        .navbar-blue .dropdown-item:hover {
            background: #EFF6FF;
            color: var(--primary);
        }

        .navbar-blue .dropdown-divider {
            margin: 0.25rem 0.5rem;
            border-color: var(--border);
        }

        .header-section {
            background: #fff;
            border-bottom: 1px solid var(--border);
        }

        .header-section h2 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text);
        }

        .card {
            border: 1px solid var(--border);
            border-radius: 0.75rem;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
            transition: box-shadow 0.2s ease, transform 0.15s ease;
        }

        .card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        }

        .card-body {
            padding: 1.5rem;
        }

        .btn-primary {
            background: var(--primary);
            border: none;
            border-radius: 0.5rem;
            padding: 0.5rem 1.25rem;
            font-weight: 600;
            font-size: 0.875rem;
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .btn-primary:hover {
            background: #1D4ED8;
            transform: translateY(-1px);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-outline-secondary {
            border: 1.5px solid var(--border);
            color: #64748B;
            border-radius: 0.5rem;
            font-weight: 500;
            font-size: 0.875rem;
            padding: 0.5rem 1.25rem;
            transition: all 0.2s ease;
        }

        .btn-outline-secondary:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: #EFF6FF;
        }

        .btn-outline-danger {
            border: 1.5px solid #FECACA;
            color: var(--danger);
            border-radius: 0.5rem;
            font-weight: 500;
            font-size: 0.875rem;
            padding: 0.5rem 1.25rem;
            transition: all 0.2s ease;
        }

        .btn-outline-danger:hover {
            background: #FEF2F2;
            border-color: var(--danger);
            color: var(--danger);
        }

        .alert {
            border-radius: 0.75rem;
            border: none;
            font-size: 0.9rem;
        }

        .alert-success {
            background: #F0FDF4;
            color: #16A34A;
        }

        .alert-danger {
            background: #FEF2F2;
            color: #DC2626;
        }

        .alert-info {
            background: #EFF6FF;
            color: #2563EB;
        }

        .text-muted {
            color: #64748B !important;
        }

        footer {
            background: #fff;
            border-top: 1px solid var(--border);
            color: #64748B;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    @include('layouts.navigation')

    @isset($header)
        <div class="header-section">
            <div class="container py-3">
                {{ $header }}
            </div>
        </div>
    @endisset

    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2 flex-shrink-0"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2 flex-shrink-0"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('status'))
            <div class="alert alert-info alert-dismissible fade show d-flex align-items-center" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2 flex-shrink-0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <main>
        {{ $slot }}
    </main>

    <footer class="py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} {{ config('app.name', 'Security Notes App') }}. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
