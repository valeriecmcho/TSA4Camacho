<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Task Manager')</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            line-height: 1.6;
        }
        header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .nav-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .brand {
            font-weight: 700;
            font-size: 1.125rem;
            color: #0f172a;
            text-decoration: none;
        }
        nav {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        nav a {
            text-decoration: none;
            color: #475569;
            font-weight: 500;
            padding: 0.375rem 0.75rem;
            border-radius: 0.375rem;
            transition: background 0.15s, color 0.15s;
        }
        nav a:hover {
            background: #f1f5f9;
            color: #0f172a;
        }
        nav a.active {
            background: #eff6ff;
            color: #1d4ed8;
        }
        main {
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        h1 {
            margin-top: 0;
            margin-bottom: 0.25rem;
            font-size: 1.5rem;
        }
        .subtitle {
            color: #64748b;
            margin-top: 0;
            margin-bottom: 1.5rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            padding: 0.75rem 0.5rem;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }
        tr:last-child td {
            border-bottom: none;
        }
        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .badge-in_progress {
            background: #dbeafe;
            color: #1e40af;
        }
        .badge-completed {
            background: #dcfce7;
            color: #166534;
        }
        .empty {
            color: #64748b;
            padding: 1.5rem 0;
            text-align: center;
        }
        .profile-grid {
            display: grid;
            gap: 1rem;
        }
        .profile-row {
            display: flex;
            flex-direction: column;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #e2e8f0;
        }
        .profile-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .profile-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }
        .profile-value {
            font-size: 1.05rem;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <header>
        <div class="nav-container">
            <a href="{{ route('welcome') }}" class="brand">TaskFlow</a>
            <nav>
                <a href="{{ route('welcome') }}" class="{{ request()->routeIs('welcome') ? 'active' : '' }}">Welcome</a>
                <a href="{{ route('tasks') }}" class="{{ request()->routeIs('tasks') ? 'active' : '' }}">Task List</a>
                <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'active' : '' }}">Profile</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>
