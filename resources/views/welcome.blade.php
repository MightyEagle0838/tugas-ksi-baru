<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Security Notes App') }}</title>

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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color: var(--text);
            background: var(--bg);
        }

        .navbar-landing {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
        }

        .navbar-landing .navbar-brand {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary);
            letter-spacing: -0.02em;
        }

        .navbar-landing .navbar-brand:hover {
            color: var(--primary);
        }

        .navbar-landing .nav-link {
            color: var(--text) !important;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.5rem 1rem !important;
            border-radius: 0.375rem;
            transition: background 0.2s ease;
        }

        .navbar-landing .nav-link:hover {
            background: #EFF6FF;
        }

        .btn-login {
            background: transparent;
            border: 1.5px solid var(--border);
            color: var(--text);
            border-radius: 0.5rem;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }

        .btn-login:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: #EFF6FF;
        }

        .btn-register {
            background: var(--primary);
            border: none;
            color: #fff;
            border-radius: 0.5rem;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            font-size: 0.875rem;
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .btn-register:hover {
            background: #1D4ED8;
            transform: translateY(-1px);
            color: #fff;
        }

        .hero {
            padding: 5rem 0 4rem;
            background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 50%, #EFF6FF 100%);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.06) 0%, transparent 70%);
            border-radius: 50%;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.05) 0%, transparent 70%);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-size: 2.75rem;
            font-weight: 800;
            line-height: 1.15;
            color: var(--text);
            margin-bottom: 1rem;
            letter-spacing: -0.03em;
        }

        .hero h1 span {
            background: linear-gradient(135deg, var(--primary), #7C3AED);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero p {
            font-size: 1.15rem;
            color: #64748B;
            max-width: 560px;
            line-height: 1.7;
            margin-bottom: 2rem;
        }

        .hero .btn-hero-primary {
            background: var(--primary);
            border: none;
            color: #fff;
            border-radius: 0.5rem;
            padding: 0.75rem 2rem;
            font-weight: 600;
            font-size: 1rem;
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .hero .btn-hero-primary:hover {
            background: #1D4ED8;
            transform: translateY(-2px);
            color: #fff;
        }

        .hero .btn-hero-secondary {
            background: #fff;
            border: 1.5px solid var(--border);
            color: var(--text);
            border-radius: 0.5rem;
            padding: 0.75rem 2rem;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.2s ease;
        }

        .hero .btn-hero-secondary:hover {
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-2px);
        }

        .hero-icon {
            width: 64px;
            height: 64px;
            background: rgba(37, 99, 235, 0.1);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            margin-bottom: 1.25rem;
        }

        .section-features {
            padding: 5rem 0;
        }

        .section-features h2 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        .section-features .lead {
            color: #64748B;
            font-size: 1.05rem;
            margin-bottom: 3rem;
        }

        .feature-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 1rem;
            padding: 2rem;
            height: 100%;
            transition: box-shadow 0.2s ease, transform 0.15s ease;
        }

        .feature-card:hover {
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.08);
            transform: translateY(-2px);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            background: #EFF6FF;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .feature-card h5 {
            font-weight: 700;
            font-size: 1.05rem;
            margin-bottom: 0.5rem;
        }

        .feature-card p {
            color: #64748B;
            font-size: 0.9rem;
            margin-bottom: 0;
            line-height: 1.6;
        }

        footer {
            background: #fff;
            border-top: 1px solid var(--border);
            padding: 2rem 0;
            color: #64748B;
            font-size: 0.85rem;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            .hero p {
                font-size: 1rem;
            }
            .hero {
                padding: 3rem 0 2.5rem;
            }
            .section-features {
                padding: 3rem 0;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-landing">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2">
                    <path d="M15.5 2H8.6c-.4 0-.8.2-1.1.5-.3.3-.5.7-.5 1.1v16.8c0 .4.2.8.5 1.1.3.3.7.5 1.1.5h9.8c.4 0 .8-.2 1.1-.5.3-.3.5-.7.5-1.1V6.5L15.5 2z"/>
                    <path d="M12 11v4"/>
                    <path d="M12 17v.01"/>
                    <path d="M10 2v4h5"/>
                </svg>
                Security Notes App
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @if (Route::has('login'))
                        @auth
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/dashboard') }}">Dashboard</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">Log in</a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item ms-md-2">
                                    <a class="btn-register" href="{{ route('register') }}">Get Started</a>
                                </li>
                            @endif
                        @endauth
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="hero-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15.5 2H8.6c-.4 0-.8.2-1.1.5-.3.3-.5.7-.5 1.1v16.8c0 .4.2.8.5 1.1.3.3.7.5 1.1.5h9.8c.4 0 .8-.2 1.1-.5.3-.3.5-.7.5-1.1V6.5L15.5 2z"/>
                            <path d="M12 11v4"/>
                            <path d="M12 17v.01"/>
                            <path d="M10 2v4h5"/>
                        </svg>
                    </div>
                    <h1>Secure Your <span>Notes</span><br>with Confidence</h1>
                    <p>Security Notes App provides a safe and intuitive platform for managing your personal notes. With enterprise-grade encryption and secure authentication, your thoughts stay private.</p>
                    <div class="d-flex flex-wrap gap-3">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn-hero-primary">Go to Dashboard</a>
                            @else
                                <a href="{{ route('register') }}" class="btn-hero-primary">Get Started Free</a>
                                <a href="{{ route('login') }}" class="btn-hero-secondary">Sign In</a>
                            @endauth
                        @endif
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="320" height="320" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="0.5" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.3;">
                            <path d="M15.5 2H8.6c-.4 0-.8.2-1.1.5-.3.3-.5.7-.5 1.1v16.8c0 .4.2.8.5 1.1.3.3.7.5 1.1.5h9.8c.4 0 .8-.2 1.1-.5.3-.3.5-.7.5-1.1V6.5L15.5 2z"/>
                            <path d="M12 11v4"/>
                            <path d="M12 17v.01"/>
                            <path d="M10 2v4h5"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-features">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Why Choose Security Notes App?</h2>
                <p class="lead">Built with security and simplicity in mind</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <h5>Secure Authentication</h5>
                        <p>Protected by Laravel's built-in authentication system with CSRF protection and encrypted sessions.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                        </div>
                        <h5>Easy Note Management</h5>
                        <p>Create, edit, and organize your notes with an intuitive interface designed for productivity.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
                        </div>
                        <h5>Responsive Design</h5>
                        <p>Access your notes seamlessly on any device with our fully responsive Bootstrap 5 interface.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container d-flex flex-wrap justify-content-between align-items-center">
            <p class="mb-0">&copy; {{ date('Y') }} Security Notes App. All rights reserved.</p>
            <div class="d-flex gap-3">
                <a href="{{ route('login') }}" class="text-decoration-none" style="color: inherit;">Privacy</a>
                <a href="{{ route('login') }}" class="text-decoration-none" style="color: inherit;">Terms</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
