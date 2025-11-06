<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Notifications\AddToProjectNotification;
use App\Notifications\AddToTaskNotification;
use App\Notifications\KickFromProjectNotification;
use App\Notifications\KickFromTaskNotification;
use App\Notifications\NewCommentNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_to_project_notification_work(): void
    {
        $this->withoutExceptionHandling();
        Notification::fake();
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner,'owner')->create();
        $user =  User::factory()->create();
        $this->actingAs($owner)->post("/project/{$project->id}/add", ['email' => $user->email]);

        Notification::assertSentTo($user, AddToProjectNotification::class);
    }
    public function test_add_to_task_notification_work(): void
    {
        $this->withoutExceptionHandling();
        Notification::fake();
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner,'owner')->create();
        $user =  User::factory()->create();
        $project->users()->attach($user);
        $task = Task::factory()->for($project)->create();
        $this->actingAs($owner)->post("/project/{$project->id}/task/{$task->id}/add", ['user_id' => $user->id]);

        Notification::assertSentTo($user, AddToTaskNotification::class);
    }
    public function test_kick_from_project_notification_work(): void
    {
        $this->withoutExceptionHandling();
        Notification::fake();
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner,'owner')->create();
        $user =  User::factory()->create();
        $project->users()->attach($user);
        $this->actingAs($owner)->delete("/project/{$project->id}/kick/{$user->id}");

        Notification::assertSentTo($user, KickFromProjectNotification::class);
    }
    public function test_kick_from_task_notification_work(): void
    {
        $this->withoutExceptionHandling();
        Notification::fake();
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner,'owner')->create();
        $user =  User::factory()->create();
        $project->users()->attach($user);
        $task = Task::factory()->for($project)->create();
        $task->users()->attach($user);
        $this->actingAs($owner)->delete("/project/{$project->id}/task/{$task->id}/kick/{$user->id}");

        Notification::assertSentTo($user, KickFromTaskNotification::class);
    }
    public function test_new_comment_notification_work(): void{
        $this->withoutExceptionHandling();
        Notification::fake();
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $users = User::factory()->count(5)->create();
        $project->users()->attach($users);
        $task->users()->attach($users);
        $comment = 'Test comment';
        $this->actingAs($owner)->post("/project/{$project->id}/task/{$task->id}/comment/add", ['content' =>  $comment]);

        Notification::assertSentTo($users, NewCommentNotification::class);
    }
}
