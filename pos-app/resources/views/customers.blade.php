@extends('layouts.app')

@section('title', 'Customer Accounts')

@section('content')
<div class="page-header">
    <h1>Customer Accounts</h1>
    <p>Browse and search all registered customers in the POS system.</p>
</div>

<div class="card">
    <div class="toolbar">
        <div class="toolbar-left">
            <span class="count-pill" id="customer-count">Showing {{ $customers->count() }} customer(s)</span>
            <input
                type="search"
                id="customer-search"
                class="search-input"
                placeholder="Search by name, email, or phone..."
                aria-label="Search customers"
            >
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline btn-sm">
            &larr; Back to Home
        </a>
    </div>

    <div class="table-wrapper">
        <table id="customers-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                @php
                    $initials = collect(explode(' ', trim($customer->full_name)))->filter()->map(fn($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
                @endphp
                <tr class="searchable-row">
                    <td style="color:#64748b; font-weight:600;">{{ $customer->id }}</td>
                    <td>
                        <div class="avatar-cell">
                            <span class="avatar">{{ $initials ?: 'C' }}</span>
                            <strong>{{ $customer->full_name }}</strong>
                        </div>
                    </td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->phone ?? '—' }}</td>
                    <td style="color:#64748b; white-space:nowrap;">{{ $customer->created_at ? \Carbon\Carbon::parse($customer->created_at)->format('M j, Y') : '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty-state">No customers registered yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    (function () {
        const input = document.getElementById('customer-search');
        const rows = document.querySelectorAll('#customers-table tbody tr.searchable-row');
        const counter = document.getElementById('customer-count');
        if (!input || !rows.length) return;

        input.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            let visible = 0;
            rows.forEach(function (row) {
                const match = row.textContent.toLowerCase().includes(q);
                row.style.display = match ? '' : 'none';
                if (match) visible++;
            });
            counter.textContent = 'Showing ' + visible + ' customer(s)';
        });
    })();
</script>
@endsection
