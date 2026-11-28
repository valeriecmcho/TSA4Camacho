@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="card hero">
    <span class="hero-badge">Point-of-Sale System</span>
    <h1>Welcome to CamachoTFA56</h1>
    <p>
        A simple, fast, and reliable Point-of-Sale system for managing your business —
        track customers, manage user accounts, and streamline daily operations with ease.
    </p>
    <div class="hero-buttons">
        <a href="{{ route('customers') }}" class="btn btn-primary">View Customers</a>
        <a href="{{ route('users') }}" class="btn btn-outline">Manage Users</a>
        <a href="{{ route('about') }}" class="btn btn-outline">Learn More</a>
    </div>
</div>

<div class="features">
    <a href="{{ route('customers') }}" class="feature-card">
        <div class="icon">👥</div>
        <h3>Customer Management</h3>
        <p>Store, search, and review all your registered customer records in one place.</p>
    </a>
    <a href="{{ route('users') }}" class="feature-card">
        <div class="icon">🔐</div>
        <h3>User Accounts</h3>
        <p>Organized access control for admins, managers, and cashiers.</p>
    </a>
    <div class="feature-card">
        <div class="icon">🧾</div>
        <h3>Transactions</h3>
        <p>Record and track every sale transaction accurately in real time.</p>
    </div>
    <div class="feature-card">
        <div class="icon">📊</div>
        <h3>Reports</h3>
        <p>Generate clear daily, weekly, and monthly sales summaries.</p>
    </div>
</div>
@endsection
