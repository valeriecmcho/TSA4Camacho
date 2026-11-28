@extends('layouts.app')

@section('title', 'User Accounts')

@section('content')
<div class="page-header">
    <h1>User Accounts</h1>
    <p>View all system users and their account details.</p>
</div>

<div class="card">
    <div class="toolbar">
        <div class="toolbar-left">
            <span class="count-pill" id="user-count">Showing {{ $users->count() }} user(s)</span>
            <input
                type="search"
                id="user-search"
                class="search-input"
                placeholder="Search by name or username..."
                aria-label="Search users"
            >
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline btn-sm">
            &larr; Back to Home
        </a>
    </div>

    <div class="table-wrapper">
        <table id="users-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                @php
                    $initials = collect(explode(' ', trim($user->full_name)))->filter()->map(fn($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
                @endphp
                <tr class="searchable-row">
                    <td style="color:#64748b; font-weight:600;">{{ $user->id }}</td>
                    <td>
                        <div class="avatar-cell">
                            <span class="avatar">{{ $initials ?: 'U' }}</span>
                            <strong>{{ $user->full_name }}</strong>
                        </div>
                    </td>
                    <td><code class="code-pill">{{ $user->username }}</code></td>
                    <td style="color:#64748b; white-space:nowrap;">{{ $user->created_at ? \Carbon\Carbon::parse($user->created_at)->format('M j, Y') : '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="empty-state">No user accounts found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    (function () {
        const input = document.getElementById('user-search');
        const rows = document.querySelectorAll('#users-table tbody tr.searchable-row');
        const counter = document.getElementById('user-count');
        if (!input || !rows.length) return;

        input.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            let visible = 0;
            rows.forEach(function (row) {
                const match = row.textContent.toLowerCase().includes(q);
                row.style.display = match ? '' : 'none';
                if (match) visible++;
            });
            counter.textContent = 'Showing ' + visible + ' user(s)';
        });
    })();
</script>
@endsection
