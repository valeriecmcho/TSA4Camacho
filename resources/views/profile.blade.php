@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="bg-white border border-slate-200/80 shadow-sm rounded-xl overflow-hidden">
    <div class="p-6 sm:p-8">
        @if ($user)
            @php
                $displayName = $user->full_name ?? $user->name;
                $initials = collect(explode(' ', trim($displayName)))->filter()->map(fn($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
            @endphp
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-100">
                <div class="flex items-center gap-4">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-blue-600 text-white text-xl font-bold shadow-sm shrink-0">
                        {{ $initials ?: 'U' }}
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">{{ $displayName }}</h1>
                        <p class="text-sm text-slate-500">{{ $user->email }}</p>
                    </div>
                </div>
                @auth
                    <a href="{{ route('profile.edit') }}" class="btn btn-secondary self-start sm:self-auto">
                        Edit Profile
                    </a>
                @endauth
            </div>

            <dl class="divide-y divide-slate-100 mt-2">
                <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Full Name</dt>
                    <dd class="sm:col-span-2 text-slate-900 font-medium">{{ $displayName }}</dd>
                </div>
                @if ($user->username)
                <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Username</dt>
                    <dd class="sm:col-span-2 text-slate-900 font-medium">
                        <code class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-sm">{{ $user->username }}</code>
                    </dd>
                </div>
                @endif
                <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Email</dt>
                    <dd class="sm:col-span-2 text-slate-900 font-medium">{{ $user->email }}</dd>
                </div>
                <div class="py-4 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Member Since</dt>
                    <dd class="sm:col-span-2 text-slate-900 font-medium">{{ $user->created_at?->format('F j, Y') ?? 'N/A' }}</dd>
                </div>
            </dl>
        @else
            <div class="text-center py-10">
                <p class="text-slate-500">No user profile found.</p>
            </div>
        @endif
    </div>
</div>
@endsection
