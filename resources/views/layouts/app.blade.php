<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'TaskFlow'))</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .badge {
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
                padding: 0.25rem 0.65rem;
                border-radius: 9999px;
                font-size: 0.75rem;
                font-weight: 600;
                text-transform: capitalize;
                white-space: nowrap;
            }
            .badge::before {
                content: '';
                width: 0.4rem;
                height: 0.4rem;
                border-radius: 9999px;
                background: currentColor;
                opacity: 0.75;
            }
            .badge-pending     { background: #fef3c7; color: #92400e; }
            .badge-in_progress { background: #dbeafe; color: #1e40af; }
            .badge-done,
            .badge-completed   { background: #dcfce7; color: #166534; }

            .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.4rem;
                padding: 0.5rem 1rem;
                border-radius: 0.5rem;
                font-size: 0.875rem;
                font-weight: 600;
                cursor: pointer;
                border: 1px solid transparent;
                text-decoration: none;
                transition: all 0.15s ease;
                white-space: nowrap;
            }
            .btn:focus-visible {
                outline: 2px solid #2563eb;
                outline-offset: 2px;
            }
            .btn-primary   { background: #2563eb; color: #fff; box-shadow: 0 1px 2px rgba(37, 99, 235, 0.2); }
            .btn-primary:hover { background: #1d4ed8; }
            .btn-secondary { background: #fff; color: #374151; border-color: #d1d5db; }
            .btn-secondary:hover { background: #f9fafb; border-color: #9ca3af; }
            .btn-danger    { background: #fef2f2; color: #dc2626; border-color: #fecaca; }
            .btn-danger:hover { background: #dc2626; color: #fff; border-color: #dc2626; }
            .btn-sm { padding: 0.35rem 0.7rem; font-size: 0.75rem; border-radius: 0.375rem; }

            .form-group { margin-bottom: 1.25rem; }
            .form-group label {
                display: block;
                font-size: 0.875rem;
                font-weight: 600;
                color: #374151;
                margin-bottom: 0.4rem;
            }
            .form-control {
                width: 100%;
                padding: 0.55rem 0.85rem;
                border: 1px solid #d1d5db;
                border-radius: 0.5rem;
                font-size: 0.925rem;
                color: #111827;
                background-color: #fff;
                outline: none;
                transition: border-color 0.15s, box-shadow 0.15s;
            }
            .form-control:focus {
                border-color: #2563eb;
                box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
            }
            .form-control.is-invalid { border-color: #ef4444; }
            .form-control.is-invalid:focus { box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15); }
            .error-msg { display: block; color: #dc2626; font-size: 0.8rem; margin-top: 0.35rem; font-weight: 500; }
            .required { color: #ef4444; }
            .form-actions { display: flex; align-items: center; gap: 0.75rem; margin-top: 1.75rem; padding-top: 1.25rem; border-top: 1px solid #f3f4f6; }

            .alert {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
                padding: 0.85rem 1rem;
                border-radius: 0.5rem;
                margin-bottom: 1.25rem;
                font-size: 0.875rem;
                font-weight: 500;
            }
            .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }

            .table-responsive { width: 100%; overflow-x: auto; }
            table { width: 100%; border-collapse: collapse; }
            th, td { text-align: left; padding: 0.875rem 0.75rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
            th {
                font-size: 0.75rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                color: #64748b;
                background: #f8fafc;
            }
            th:first-child { border-top-left-radius: 0.5rem; }
            th:last-child { border-top-right-radius: 0.5rem; }
            tbody tr { transition: background-color 0.12s ease; }
            tbody tr:hover { background-color: #f8fafc; }
            tbody tr:last-child td { border-bottom: none; }
        </style>
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white border-b border-slate-200/80">
                    <div class="max-w-5xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1">
                @hasSection('content')
                    <div class="py-8 sm:py-10">
                        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                            @yield('content')
                        </div>
                    </div>
                @else
                    {{ $slot ?? '' }}
                @endif
            </main>

            <footer class="bg-white border-t border-slate-200/80 mt-auto">
                <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                    <p>&copy; {{ date('Y') }} TaskFlow. All rights reserved.</p>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('welcome') }}" class="hover:text-slate-800 transition">Today</a>
                        <a href="{{ route('tasks.index') }}" class="hover:text-slate-800 transition">All Tasks</a>
                        <a href="{{ route('about') }}" class="hover:text-slate-800 transition">About</a>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
