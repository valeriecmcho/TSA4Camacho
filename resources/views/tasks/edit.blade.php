@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-4">
        <a href="{{ route('tasks.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Back to Task List
        </a>
    </div>

    <div class="bg-white border border-slate-200/80 shadow-sm rounded-xl overflow-hidden">
        <div class="p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight mb-1">Edit Task</h1>
            <p class="text-sm text-slate-500 mb-6">Update the task details below.</p>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('tasks.update', $task) }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                {{-- Title --}}
                <div class="form-group">
                    <label for="title">Title <span class="required">*</span></label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $task->title) }}"
                        placeholder="Enter task title"
                        class="form-control @error('title') is-invalid @enderror"
                        maxlength="255"
                        required
                    >
                    @error('title')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="form-group">
                    <label for="status">Status <span class="required">*</span></label>
                    <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                        <option value="">— Select status —</option>
                        @foreach (['pending' => 'Pending', 'in_progress' => 'In Progress', 'done' => 'Done'] as $val => $label)
                            <option value="{{ $val }}" {{ old('status', $task->status) === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Task Date --}}
                <div class="form-group">
                    <label for="task_date">Date <span class="required">*</span></label>
                    <input
                        type="date"
                        id="task_date"
                        name="task_date"
                        value="{{ old('task_date', $task->task_date->toDateString()) }}"
                        class="form-control @error('task_date') is-invalid @enderror"
                        required
                    >
                    @error('task_date')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Task</button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
