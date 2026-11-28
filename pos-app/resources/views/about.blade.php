@extends('layouts.app')

@section('title', 'About')

@section('content')
<div class="page-header">
    <h1>About CamachoTFA56</h1>
    <p>Learn more about our Point-of-Sale system and what powers it.</p>
</div>

<div class="card">
    <p style="font-size:1rem; color:#475569; line-height:1.7; margin-bottom:1.75rem;">
        <strong style="color:#0f172a;">CamachoTFA56</strong> is a lightweight Point-of-Sale system built with
        <strong style="color:#0f172a;">Laravel</strong>. It is designed to help small and medium businesses
        streamline their sales operations, manage customers, and control user access —
        all from a clean, intuitive interface.
    </p>

    <div class="about-grid">
        <div class="about-section">
            <h3><span>✨</span> Key Features</h3>
            <ul>
                <li>Customer account management</li>
                <li>Role-based user access control</li>
                <li>Real-time transaction recording</li>
                <li>Daily and monthly sales reports</li>
                <li>Inventory tracking integration</li>
                <li>Clean, responsive UI</li>
            </ul>
        </div>

        <div class="about-section">
            <h3><span>🛠</span> Tech Stack</h3>
            <ul>
                <li>Laravel 12 (PHP 8.2)</li>
                <li>Blade Templating Engine</li>
                <li>SQLite (development) / MySQL (production)</li>
                <li>Custom Responsive CSS Design System</li>
                <li>Artisan CLI for scaffolding</li>
            </ul>
        </div>

        <div class="about-section">
            <h3><span>👤</span> User Roles</h3>
            <ul>
                <li>Super Admin &ndash; full system access</li>
                <li>Manager &ndash; reports and staff control</li>
                <li>Cashier &ndash; sales and transactions</li>
                <li>Inventory Staff &ndash; stock management</li>
                <li>Reports Viewer &ndash; read-only reports</li>
            </ul>
        </div>

        <div class="about-section">
            <h3><span>📋</span> Roadmap</h3>
            <ul>
                <li>Database-backed customer &amp; user CRUD</li>
                <li>Authentication &amp; session management</li>
                <li>Barcode / QR code scanning support</li>
                <li>PDF receipt generation</li>
                <li>Dashboard analytics charts</li>
            </ul>
        </div>
    </div>

    <div style="margin-top:2rem; display:flex; justify-content:center; gap:0.75rem; flex-wrap:wrap;">
        <a href="{{ route('home') }}" class="btn btn-primary">Back to Home</a>
        <a href="{{ route('customers') }}" class="btn btn-outline">View Customers</a>
        <a href="{{ route('users') }}" class="btn btn-outline">View Users</a>
    </div>
</div>
@endsection
