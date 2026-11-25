<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\View\View;

class PageController extends Controller
{
    public function welcome(): View
    {
        $today = today();
        $tasks = Task::whereDate('task_date', $today)
            ->orderBy('id')
            ->get();

        return view('welcome', [
            'tasks' => $tasks,
            'today' => $today,
        ]);
    }

    public function tasks(): View
    {
        $tasks = Task::orderBy('task_date')
            ->orderBy('id')
            ->get();

        return view('tasks', [
            'tasks' => $tasks,
        ]);
    }

    public function profile(): View
    {
        $user = User::first();

        return view('profile', [
            'user' => $user,
        ]);
    }

    public function about(): View
    {
        return view('about');
    }
}
