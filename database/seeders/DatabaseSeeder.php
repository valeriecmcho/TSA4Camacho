<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Camacho Developer',
            'username' => 'camacho_dev',
            'full_name' => 'Camacho Developer',
            'email' => 'camacho@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();
        $tomorrow = now()->addDay()->toDateString();
        $nextWeek = now()->addDays(3)->toDateString();

        $tasks = [
            [
                'title' => 'Review database schema and migrations',
                'status' => 'completed',
                'task_date' => $yesterday,
            ],
            [
                'title' => 'Set up Laravel Eloquent models',
                'status' => 'completed',
                'task_date' => $yesterday,
            ],
            [
                'title' => 'Prepare daily standup notes',
                'status' => 'completed',
                'task_date' => $today,
            ],
            [
                'title' => 'Implement Welcome and Task List pages',
                'status' => 'in_progress',
                'task_date' => $today,
            ],
            [
                'title' => 'Verify Profile and About routes',
                'status' => 'pending',
                'task_date' => $today,
            ],
            [
                'title' => 'Write feature tests for all pages',
                'status' => 'pending',
                'task_date' => $today,
            ],
            [
                'title' => 'Code review and UI polish',
                'status' => 'pending',
                'task_date' => $tomorrow,
            ],
            [
                'title' => 'Deploy updates to staging environment',
                'status' => 'pending',
                'task_date' => $tomorrow,
            ],
            [
                'title' => 'Sprint retrospective meeting',
                'status' => 'pending',
                'task_date' => $nextWeek,
            ],
            [
                'title' => 'Plan next milestone deliverables',
                'status' => 'pending',
                'task_date' => $nextWeek,
            ],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}
