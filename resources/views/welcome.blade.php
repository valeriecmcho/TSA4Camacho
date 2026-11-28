@extends('layouts.app')

@section('title', "Welcome — Today's Tasks")

@section('content')
@php
    $totalCount = $tasks->count();
    $pendingCount = $tasks->where('status', 'pending')->count();
    $inProgressCount = $tasks->where('status', 'in_progress')->count();
    $doneCount = $tasks->whereIn('status', ['done', 'completed'])->count();
@endphp

<div class="space-y-6">
    <!-- Hero / Header Card -->
    <div class="bg-white border border-slate-200/80 shadow-sm rounded-xl p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full mb-2">
                    {{ $today->format('l, F j, Y') }}
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Today's Tasks</h1>
                <p class="text-sm text-slate-500 mt-1">Stay focused on what's scheduled for today.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                    View All Tasks
                </a>
                @auth
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        New Task
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Sign in to Manage</a>
                @endauth
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6 pt-6 border-t border-slate-100">
            <div class="rounded-lg bg-slate-50 border border-slate-200/60 p-3.5">
                <p class="text-xs font-medium text-slate-500">Total Today</p>
                <p class="text-2xl font-bold text-slate-900 mt-0.5">{{ $totalCount }}</p>
            </div>
            <div class="rounded-lg bg-amber-50/70 border border-amber-200/60 p-3.5">
                <p class="text-xs font-medium text-amber-700">Pending</p>
                <p class="text-2xl font-bold text-amber-900 mt-0.5">{{ $pendingCount }}</p>
            </div>
            <div class="rounded-lg bg-blue-50/70 border border-blue-200/60 p-3.5">
                <p class="text-xs font-medium text-blue-700">In Progress</p>
                <p class="text-2xl font-bold text-blue-900 mt-0.5">{{ $inProgressCount }}</p>
            </div>
            <div class="rounded-lg bg-emerald-50/70 border border-emerald-200/60 p-3.5">
                <p class="text-xs font-medium text-emerald-700">Completed</p>
                <p class="text-2xl font-bold text-emerald-900 mt-0.5">{{ $doneCount }}</p>
            </div>
        </div>
    </div>

    <!-- Task List Card -->
    <div class="bg-white border border-slate-200/80 shadow-sm rounded-xl overflow-hidden">
        <div class="p-6">
            @if ($tasks->isEmpty())
                <div class="text-center py-10 px-4">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 text-slate-400 mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                    </div>
                    <h2 class="text-base font-semibold text-slate-900">No tasks scheduled for today</h2>
                    <p class="text-sm text-slate-500 mt-1 max-w-sm mx-auto">
                        Your schedule for {{ $today->format('F j') }} is clear.
                        @auth Create a task to get started. @endauth
                    </p>
                    @auth
                        <div class="mt-4">
                            <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ New Task</a>
                        </div>
                    @endauth
                </div>
            @else
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Date</th>
                                @auth<th class="text-right">Actions</th>@endauth
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tasks as $task)
                                <tr>
                                    <td class="font-medium text-slate-900">{{ $task->title }}</td>
                                    <td>
                                        <span class="badge badge-{{ $task->status }}">
                                            {{ str_replace('_', ' ', $task->status) }}
                                        </span>
                                    </td>
                                    <td class="text-slate-500 text-sm whitespace-nowrap">{{ $task->task_date->format('M j, Y') }}</td>
                                    @auth
                                    <td class="text-right">
                                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-secondary">Edit</a>
                                    </td>
                                    @endauth
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
