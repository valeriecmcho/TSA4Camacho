<?php

namespace Tests\Feature;

use App\Mail\TaskCompletedMail;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TaskCrudAndMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_are_accessible_to_guests(): void
    {
        $this->seed();

        $this->get('/')->assertOk();
        $this->get('/tasks')->assertOk();
        $this->get('/profile')->assertOk();
        $this->get('/about')->assertOk();
    }

    public function test_guests_cannot_access_create_edit_update_or_delete_task_routes(): void
    {
        $task = Task::create([
            'title' => 'Guest Guarded Task',
            'status' => 'pending',
            'task_date' => today(),
        ]);

        $this->get('/tasks/create')->assertRedirect('/login');
        $this->post('/tasks', [
            'title' => 'Unauthorized',
            'status' => 'pending',
            'task_date' => today()->toDateString(),
        ])->assertRedirect('/login');

        $this->get("/tasks/{$task->id}/edit")->assertRedirect('/login');
        $this->put("/tasks/{$task->id}", [
            'title' => 'Unauthorized Update',
            'status' => 'done',
            'task_date' => today()->toDateString(),
        ])->assertRedirect('/login');

        $this->delete("/tasks/{$task->id}")->assertRedirect('/login');
    }

    public function test_authenticated_user_can_create_task_and_validation_is_enforced(): void
    {
        $user = User::factory()->create();

        // Validation errors on invalid payload
        $this->actingAs($user)
            ->post('/tasks', [
                'title' => '',
                'status' => 'invalid_status',
                'task_date' => 'not-a-date',
            ])
            ->assertSessionHasErrors(['title', 'status', 'task_date']);

        // Valid creation
        $this->actingAs($user)
            ->post('/tasks', [
                'title' => 'Finish TSA4 CRUD',
                'status' => 'pending',
                'task_date' => today()->toDateString(),
            ])
            ->assertRedirect('/tasks');

        $this->assertDatabaseHas('tasks', [
            'title' => 'Finish TSA4 CRUD',
            'status' => 'pending',
            'is_archived' => false,
        ]);
    }

    public function test_authenticated_user_can_soft_delete_task_using_is_archived(): void
    {
        $user = User::factory()->create();
        $task = Task::create([
            'title' => 'Task To Archive',
            'status' => 'pending',
            'task_date' => today(),
        ]);

        $this->actingAs($user)
            ->delete("/tasks/{$task->id}")
            ->assertRedirect('/tasks');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'is_archived' => true,
        ]);

        $this->get('/tasks')->assertDontSee('Task To Archive');
        $this->get('/')->assertDontSee('Task To Archive');
    }

    public function test_marking_pending_task_as_done_sends_email_and_updating_already_done_task_does_not_resend(): void
    {
        Mail::fake();
        config(['mail.task_completed_recipient' => 'reviewer@example.com']);

        $user = User::factory()->create();
        $task = Task::create([
            'title' => 'Deploy to production',
            'status' => 'pending',
            'task_date' => today(),
        ]);

        // 1. Mark pending task as done -> email SHOULD be sent once
        $this->actingAs($user)
            ->put("/tasks/{$task->id}", [
                'title' => 'Deploy to production',
                'status' => 'done',
                'task_date' => today()->toDateString(),
            ])
            ->assertRedirect('/tasks');

        Mail::assertSent(TaskCompletedMail::class, function (TaskCompletedMail $mail) use ($task) {
            return $mail->hasTo('reviewer@example.com')
                && $mail->task->id === $task->id;
        });
        Mail::assertSentCount(1);

        // 2. Update an already-done task -> email should NOT be resent
        $this->actingAs($user)
            ->put("/tasks/{$task->id}", [
                'title' => 'Deploy to production (updated title)',
                'status' => 'done',
                'task_date' => today()->toDateString(),
            ])
            ->assertRedirect('/tasks');

        Mail::assertSentCount(1);
    }
}
