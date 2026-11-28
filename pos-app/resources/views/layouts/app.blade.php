<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CamachoTFA56 – @yield('title', 'Home')</title>
    <style>
        /* ── Reset & Base ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Navbar ── */
        .navbar {
            background: #0f172a;
            position: sticky;
            top: 0;
            z-index: 40;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
        }
        .nav-inner {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 1.5rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .nav-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 1.15rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            letter-spacing: -0.01em;
            white-space: nowrap;
        }
        .nav-brand-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: #e94560;
            color: #fff;
            font-size: 1rem;
            box-shadow: 0 2px 6px rgba(233, 69, 96, 0.35);
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }
        .nav-links a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 0.45rem 0.9rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }
        .nav-links a.active {
            background: #e94560;
            color: #fff;
            font-weight: 600;
        }
        .nav-toggle {
            display: none;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #e2e8f0;
            border-radius: 8px;
            padding: 0.4rem 0.55rem;
            cursor: pointer;
            align-items: center;
            justify-content: center;
        }
        .nav-toggle:hover { background: rgba(255, 255, 255, 0.08); }

        @media (max-width: 640px) {
            .nav-toggle { display: inline-flex; }
            .nav-links {
                display: none;
                flex-direction: column;
                align-items: stretch;
                position: absolute;
                top: 64px;
                left: 0;
                right: 0;
                background: #0f172a;
                padding: 0.75rem 1.25rem 1rem;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                box-shadow: 0 8px 20px rgba(15, 23, 42, 0.25);
            }
            .nav-links.open { display: flex; }
            .nav-links a { padding: 0.65rem 0.9rem; }
        }

        /* ── Page container ── */
        .container {
            width: 100%;
            max-width: 1120px;
            margin: 2rem auto;
            padding: 0 1.5rem;
            flex: 1;
        }

        /* ── Page header ── */
        .page-header {
            margin-bottom: 1.5rem;
        }
        .page-header h1 {
            font-size: 1.85rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .page-header p {
            color: #64748b;
            margin-top: 0.25rem;
            font-size: 0.95rem;
        }

        /* ── Card ── */
        .card {
            background: #fff;
            border-radius: 14px;
            padding: 1.75rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05), 0 4px 16px rgba(15, 23, 42, 0.03);
        }

        /* ── Hero (home) ── */
        .hero {
            text-align: center;
            padding: 3.25rem 2rem;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            margin-bottom: 1.75rem;
        }
        .hero-badge {
            display: inline-block;
            padding: 0.3rem 0.85rem;
            border-radius: 9999px;
            background: #fff1f2;
            color: #e11d48;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 1rem;
        }
        .hero h1 {
            font-size: clamp(1.85rem, 4vw, 2.5rem);
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.025em;
            margin-bottom: 0.85rem;
        }
        .hero p {
            font-size: 1.05rem;
            color: #475569;
            max-width: 600px;
            margin: 0 auto 2rem;
            line-height: 1.65;
        }
        .hero-buttons {
            display: flex;
            gap: 0.85rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* ── Buttons ── */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.65rem 1.35rem;
            border-radius: 9px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .btn-primary {
            background: #e94560;
            color: #fff;
            box-shadow: 0 2px 6px rgba(233, 69, 96, 0.25);
        }
        .btn-primary:hover { background: #d63651; transform: translateY(-1px); }
        .btn-outline {
            background: #fff;
            border-color: #cbd5e1;
            color: #0f172a;
        }
        .btn-outline:hover { background: #f8fafc; border-color: #94a3b8; }
        .btn-sm { padding: 0.45rem 0.9rem; font-size: 0.82rem; border-radius: 7px; }

        /* ── Feature cards ── */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 1.25rem;
        }
        .feature-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .feature-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07);
            border-color: #cbd5e1;
        }
        .feature-card .icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #fff1f2;
            font-size: 1.35rem;
            margin-bottom: 0.9rem;
        }
        .feature-card h3 { font-size: 1.02rem; font-weight: 700; color: #0f172a; }
        .feature-card p { font-size: 0.875rem; color: #64748b; margin-top: 0.35rem; line-height: 1.5; }

        /* ── About page ── */
        .about-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.25rem;
        }
        @media (max-width: 700px) { .about-grid { grid-template-columns: 1fr; } }
        .about-section {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.35rem;
        }
        .about-section h3 {
            color: #0f172a;
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }
        .about-section ul { padding-left: 1.15rem; }
        .about-section ul li { margin-bottom: 0.45rem; color: #475569; font-size: 0.9rem; }

        /* ── Toolbar & Search ── */
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 0.85rem;
            margin-bottom: 1.25rem;
        }
        .toolbar-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
            flex: 1;
        }
        .count-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.3rem 0.75rem;
            border-radius: 9999px;
            background: #f1f5f9;
            color: #475569;
            font-size: 0.82rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .search-input {
            padding: 0.5rem 0.85rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.875rem;
            color: #0f172a;
            min-width: 220px;
            flex: 1;
            max-width: 320px;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .search-input:focus {
            border-color: #e94560;
            box-shadow: 0 0 0 3px rgba(233, 69, 96, 0.14);
        }

        /* ── Table ── */
        .table-wrapper { overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 10px; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        thead tr { background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
        thead th {
            padding: 0.85rem 1rem;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            white-space: nowrap;
        }
        tbody tr { border-bottom: 1px solid #f1f5f9; transition: background 0.12s ease; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f8fafc; }
        tbody td { padding: 0.85rem 1rem; color: #334155; vertical-align: middle; }

        .avatar-cell {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
        }
        .avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 9999px;
            background: #fff1f2;
            color: #e11d48;
            font-size: 0.78rem;
            font-weight: 700;
            flex-shrink: 0;
        }
        .code-pill {
            background: #f1f5f9;
            color: #334155;
            padding: 0.2rem 0.55rem;
            border-radius: 6px;
            font-size: 0.82rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        }
        .empty-state {
            text-align: center;
            padding: 2.5rem 1rem;
            color: #64748b;
            font-size: 0.92rem;
        }

        /* ── Footer ── */
        footer {
            background: #fff;
            border-top: 1px solid #e2e8f0;
            margin-top: auto;
        }
        .footer-inner {
            max-width: 1120px;
            margin: 0 auto;
            padding: 1.25rem 1.5rem;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.82rem;
            color: #64748b;
        }
        .footer-links { display: flex; gap: 1.25rem; }
        .footer-links a { color: #64748b; text-decoration: none; }
        .footer-links a:hover { color: #0f172a; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-inner">
        <a class="nav-brand" href="{{ route('home') }}">
            <span class="nav-brand-icon">🛒</span>
            <span>CamachoTFA56</span>
        </a>

        <button type="button" class="nav-toggle" aria-label="Toggle navigation" onclick="document.getElementById('pos-nav-links').classList.toggle('open')">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <div class="nav-links" id="pos-nav-links">
            <a href="{{ route('home') }}"      class="{{ request()->routeIs('home')      ? 'active' : '' }}">Home</a>
            <a href="{{ route('about') }}"     class="{{ request()->routeIs('about')     ? 'active' : '' }}">About</a>
            <a href="{{ route('customers') }}" class="{{ request()->routeIs('customers') ? 'active' : '' }}">Customers</a>
            <a href="{{ route('users') }}"     class="{{ request()->routeIs('users')     ? 'active' : '' }}">Users</a>
        </div>
    </div>
</nav>

<main class="container">
    @yield('content')
</main>

<footer>
    <div class="footer-inner">
        <span>&copy; {{ date('Y') }} CamachoTFA56 &mdash; Point-of-Sale System</span>
        <div class="footer-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('customers') }}">Customers</a>
            <a href="{{ route('users') }}">Users</a>
            <a href="{{ route('about') }}">About</a>
        </div>
    </div>
</footer>

</body>
</html>
