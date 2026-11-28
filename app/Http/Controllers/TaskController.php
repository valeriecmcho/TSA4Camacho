<?php

namespace App\Http\Controllers;

use App\Mail\TaskCompletedMail;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class TaskController extends Controller
{
    // ── List (public) ──────────────────────────────────────────────────────────
    public function index(): View
    {
        $tasks = Task::where('is_archived', false)
            ->orderBy('task_date')
            ->orderBy('id')
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    // ── Create form ────────────────────────────────────────────────────────────
    public function create(): View
    {
        return view('tasks.create');
    }

    // ── Store ──────────────────────────────────────────────────────────────────
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'     => ['required', 'string', 'max:255'],
            'status'    => ['required', 'in:pending,in_progress,done'],
            'task_date' => ['required', 'date'],
        ]);

        Task::create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    // ── Edit form ──────────────────────────────────────────────────────────────
    public function edit(Task $task): View
    {
        return view('tasks.edit', compact('task'));
    }

    // ── Update ─────────────────────────────────────────────────────────────────
    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'title'     => ['required', 'string', 'max:255'],
            'status'    => ['required', 'in:pending,in_progress,done'],
            'task_date' => ['required', 'date'],
        ]);

        $previousStatus = $task->status;

        $task->update($validated);

        // Send notification only when transitioning TO "done"
        if ($previousStatus !== 'done' && $validated['status'] === 'done') {
            $recipient = config('mail.task_completed_recipient',
                config('mail.from.address', 'admin@example.com'));

            Mail::to($recipient)->send(new TaskCompletedMail($task));
        }

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    // ── Soft-delete (archive) ──────────────────────────────────────────────────
    public function destroy(Task $task): RedirectResponse
    {
        $task->update(['is_archived' => true]);

        return redirect()->route('tasks.index')
            ->with('success', 'Task archived successfully.');
    }
}
