<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PageController extends Controller
{
    public function welcome(): View
    {
        $today = today();
        $tasks = Task::where('is_archived', false)
            ->whereDate('task_date', $today)
            ->orderBy('id')
            ->get();

        return view('welcome', [
            'tasks' => $tasks,
            'today' => $today,
        ]);
    }

    public function profile(): View
    {
        // Show the authenticated user if logged in, otherwise fall back to the seeded user
        $user = Auth::user() ?? User::first();

        return view('profile', [
            'user' => $user,
        ]);
    }

    public function about(): View
    {
        return view('about');
    }
}
