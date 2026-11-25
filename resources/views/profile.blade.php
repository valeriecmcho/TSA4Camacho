@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <div class="card">
        <h1>User Profile</h1>
        <p class="subtitle">Account details for the registered user</p>

        @if ($user)
            <div class="profile-grid">
                <div class="profile-row">
                    <span class="profile-label">Full Name</span>
                    <span class="profile-value">{{ $user->full_name }}</span>
                </div>
                <div class="profile-row">
                    <span class="profile-label">Username</span>
                    <span class="profile-value">{{ $user->username }}</span>
                </div>
                <div class="profile-row">
                    <span class="profile-label">Email</span>
                    <span class="profile-value">{{ $user->email }}</span>
                </div>
            </div>
        @else
            <p class="empty">No user profile found.</p>
        @endif
    </div>
@endsection
