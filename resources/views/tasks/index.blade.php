@extends('layouts.app')

@section('title', 'Task List')

@section('content')
<div class="bg-white border border-slate-200/80 shadow-sm rounded-xl overflow-hidden"
     x-data="{ search: '', statusFilter: 'all' }">
    <div class="p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">All Tasks</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Active tasks ordered by scheduled date ({{ $tasks->count() }} total)
                </p>
            </div>
            @auth
                <a href="{{ route('tasks.create') }}" class="btn btn-primary self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    New Task
                </a>
            @endauth
        </div>

        @if (session('success'))
            <div class="alert alert-success" x-data="{ show: true }" x-show="show" x-transition>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" @click="show = false" aria-label="Dismiss" class="text-emerald-700 hover:text-emerald-900 text-lg leading-none">&times;</button>
            </div>
        @endif

        @if ($tasks->isEmpty())
            <div class="text-center py-12 px-4 border border-dashed border-slate-200 rounded-xl bg-slate-50/50">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 text-slate-400 mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <h2 class="text-base font-semibold text-slate-900">No tasks found</h2>
                <p class="text-sm text-slate-500 mt-1">Get started by creating your first task.</p>
                @auth
                    <div class="mt-4">
                        <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Create Task</a>
                    </div>
                @endauth
            </div>
        @else
            <!-- Filter & Search Bar -->
            <div class="flex flex-col sm:flex-row gap-3 mb-5">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z" />
                    </svg>
                    <input
                        type="text"
                        x-model="search"
                        placeholder="Search tasks by title..."
                        class="w-full pl-9 pr-3 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15"
                    >
                </div>
                <div class="flex flex-wrap gap-1.5">
                    @foreach (['all' => 'All', 'pending' => 'Pending', 'in_progress' => 'In Progress', 'done' => 'Done'] as $key => $label)
                        <button
                            type="button"
                            @click="statusFilter = '{{ $key }}'"
                            :class="statusFilter === '{{ $key }}' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                            class="px-3 py-1.5 text-xs font-semibold rounded-lg border transition"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Title</th>
                            <th>Status</th>
                            @auth<th class="text-right">Actions</th>@endauth
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $task)
                            <tr
                                x-show="(statusFilter === 'all' || statusFilter === '{{ $task->status }}') && ('{{ strtolower(addslashes($task->title)) }}'.includes(search.toLowerCase()))"
                            >
                                <td class="text-slate-500 text-sm whitespace-nowrap">{{ $task->task_date->format('M j, Y') }}</td>
                                <td class="font-medium text-slate-900">{{ $task->title }}</td>
                                <td>
                                    <span class="badge badge-{{ $task->status }}">
                                        {{ str_replace('_', ' ', $task->status) }}
                                    </span>
                                </td>
                                @auth
                                <td class="text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-secondary">Edit</a>
                                        <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                              onsubmit="return confirm('Archive this task? It will be soft-deleted.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Archive</button>
                                        </form>
                                    </div>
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
@endsection
