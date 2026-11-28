<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-900 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-slate-200/80 overflow-hidden shadow-sm rounded-xl">
                <div class="p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Welcome back, {{ Auth::user()->name }}!</h3>
                        <p class="text-sm text-slate-500 mt-1">{{ __("You're logged in and ready to manage your tasks.") }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2.5">
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">View Tasks</a>
                        <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ New Task</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
