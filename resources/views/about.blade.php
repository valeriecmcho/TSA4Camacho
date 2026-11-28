@extends('layouts.app')

@section('title', 'About')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-slate-200/80 shadow-sm rounded-xl p-6 sm:p-8">
        <span class="inline-flex items-center text-xs font-semibold uppercase tracking-wider text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full mb-2">
            Overview
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mb-2">About TaskFlow</h1>
        <p class="text-slate-600 leading-relaxed max-w-2xl">
            TaskFlow is a lightweight Laravel task management application built to organize
            daily schedules and track task progress. It features full CRUD task management,
            authentication via Laravel Breeze, soft deletion with archiving, and email
            notifications when tasks are completed.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6 pt-6 border-t border-slate-100">
            <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/60">
                <h2 class="text-sm font-semibold text-slate-900 mb-1">Daily Focus</h2>
                <p class="text-sm text-slate-600">View tasks scheduled for today at a glance with live status breakdowns.</p>
            </div>
            <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/60">
                <h2 class="text-sm font-semibold text-slate-900 mb-1">Soft-Delete Archiving</h2>
                <p class="text-sm text-slate-600">Archive completed or unneeded tasks safely without losing historical records.</p>
            </div>
            <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/60">
                <h2 class="text-sm font-semibold text-slate-900 mb-1">Breeze Authentication</h2>
                <p class="text-sm text-slate-600">Secure registration, login, and profile management powered by Laravel Breeze.</p>
            </div>
            <div class="p-4 rounded-lg bg-slate-50 border border-slate-200/60">
                <h2 class="text-sm font-semibold text-slate-900 mb-1">Completion Notifications</h2>
                <p class="text-sm text-slate-600">Automatic email notifications triggered whenever a task is marked done.</p>
            </div>
        </div>
    </div>

    <div class="bg-white border border-slate-200/80 shadow-sm rounded-xl p-6 sm:p-8">
        <h2 class="text-lg font-bold text-slate-900 mb-4">Technical Details</h2>
        <dl class="divide-y divide-slate-100">
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-1">
                <dt class="text-xs uppercase tracking-wider text-slate-500 font-semibold pt-0.5">Developer</dt>
                <dd class="sm:col-span-2 text-slate-900 font-medium">Antigravity (AI Software Engineer)</dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-1">
                <dt class="text-xs uppercase tracking-wider text-slate-500 font-semibold pt-0.5">Framework</dt>
                <dd class="sm:col-span-2 text-slate-900 font-medium">Laravel 12 &amp; Eloquent ORM</dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-1">
                <dt class="text-xs uppercase tracking-wider text-slate-500 font-semibold pt-0.5">Auth</dt>
                <dd class="sm:col-span-2 text-slate-900 font-medium">Laravel Breeze (Blade stack)</dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-1">
                <dt class="text-xs uppercase tracking-wider text-slate-500 font-semibold pt-0.5">Email</dt>
                <dd class="sm:col-span-2 text-slate-900 font-medium">Log driver (task-completed notification)</dd>
            </div>
            <div class="py-3 grid grid-cols-1 sm:grid-cols-3 gap-1">
                <dt class="text-xs uppercase tracking-wider text-slate-500 font-semibold pt-0.5">Pages</dt>
                <dd class="sm:col-span-2 text-slate-900 font-medium">Welcome (/), Tasks (/tasks), Profile (/profile), About (/about)</dd>
            </div>
        </dl>
    </div>
</div>
@endsection
