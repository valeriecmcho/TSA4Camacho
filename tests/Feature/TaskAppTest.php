<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskAppTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_one_user_and_at_least_eight_tasks_across_three_dates(): void
    {
        $this->seed();

        $this->assertSame(1, User::count());
        $this->assertGreaterThanOrEqual(8, Task::count());

        $distinctDates = Task::query()->pluck('task_date')->map->toDateString()->unique();
        $this->assertGreaterThanOrEqual(3, $distinctDates->count());
        $this->assertTrue($distinctDates->contains(today()->toDateString()));
    }

    public function test_welcome_page_displays_only_todays_tasks(): void
    {
        $this->seed();

        $response = $this->get('/');
        $response->assertStatus(200);

        $todayTasks = Task::whereDate('task_date', today())->get();
        $otherTasks = Task::whereDate('task_date', '!=', today())->get();

        foreach ($todayTasks as $task) {
            $response->assertSee($task->title);
        }

        foreach ($otherTasks as $task) {
            $response->assertDontSee($task->title);
        }
    }

    public function test_tasks_page_displays_all_tasks_ordered_by_date(): void
    {
        $this->seed();

        $response = $this->get('/tasks');
        $response->assertStatus(200);

        $orderedTitles = Task::orderBy('task_date')->orderBy('id')->pluck('title')->all();
        $response->assertSeeInOrder($orderedTitles);
    }

    public function test_profile_page_displays_the_single_user_record(): void
    {
        $this->seed();
        $user = User::firstOrFail();

        $response = $this->get('/profile');
        $response->assertStatus(200);
        $response->assertSee($user->username);
        $response->assertSee($user->full_name);
        $response->assertSee($user->email);
    }

    public function test_about_page_displays_developer_information(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
        $response->assertSee('Antigravity');
    }
}
