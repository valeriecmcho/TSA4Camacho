@extends('layouts.app')

@section('title', 'About')

@section('content')
    <div class="card">
        <h1>About TaskFlow</h1>
        <p class="subtitle">Application and developer information</p>

        <p>
            TaskFlow is a lightweight Laravel task management application built to organize
            daily schedules and track task progress.
        </p>

        <div class="profile-grid">
            <div class="profile-row">
                <span class="profile-label">Developer</span>
                <span class="profile-value">Antigravity (AI Software Engineer)</span>
            </div>
            <div class="profile-row">
                <span class="profile-label">Framework</span>
                <span class="profile-value">Laravel 12 &amp; Eloquent ORM</span>
            </div>
            <div class="profile-row">
                <span class="profile-label">Pages</span>
                <span class="profile-value">Welcome (/), Task List (/tasks), Profile (/profile), About (/about)</span>
            </div>
        </div>
    </div>
@endsection
