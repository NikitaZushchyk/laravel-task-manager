<?php

namespace Tests\Feature\Project;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_user_can_see_create_task()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $response = $this->actingAs($user)->get("/project/{$project->id}/task/create");

        $response->assertStatus(200);
        $response->assertViewIs('projects.tasks.create');
    }
    public function test_another_user_cannot_see_create_task()
    {
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $anotherUser = User::factory()->create();
        $response = $this->actingAs($anotherUser)->get("/project/{$project->id}/task/create");

        $response->assertStatus(403);
    }
    public function test_participant_user_cannot_see_create_task()
    {
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $participant = User::factory()->create();
        $project->users()->attach($participant);
        $response = $this->actingAs($participant)->get("/project/{$project->id}/task/create");

        $response->assertStatus(403);
    }
    public function test_user_can_do_create_task()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $project =  Project::factory()->for($user,'owner')->create();
        $task = [
            'title' => "Test Task",
            'description' => "Test Description",
            'status' => TaskStatus::Pending->value,
            'priority' => TaskPriority::Normal->value,
        ];
        $response = $this->actingAs($user)->post("/project/{$project->id}/task/create",$task);

        $response->assertStatus(302);
        $task = Task::first();
        $response->assertRedirect("/project/{$project->id}/task/show/{$task->id}");
        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'title' => 'Test Task',
            'description' => 'Test Description',
        ]);
    }
    public function test_user_cannot_do_create_task_without_title()
    {
        $user = User::factory()->create();
        $project =  Project::factory()->for($user,'owner')->create();
        $task = [
            'title' => "",
            'description' => "Test Description",
            'status' => TaskStatus::Pending->value,
            'priority' => TaskPriority::Normal->value,
        ];
        $this->actingAs($user)->get("/project/{$project->id}/task/create");
        $response = $this->actingAs($user)->post("/project/{$project->id}/task/create",$task);

        $response->assertStatus(302);
        $response->assertRedirect("/project/{$project->id}/task/create");
        $response->assertSessionHasErrors('title');
        $this->assertDatabaseMissing('tasks', [
            'project_id' => $project->id,
            'title' => 'Test Task',
            'description' => 'Test Description',
        ]);
    }
    public function test_another_user_cannot_do_create_task()
    {
        $user = User::factory()->create();
        $project =  Project::factory()->for($user,'owner')->create();
        $task = [
            'title' => "Test Task",
            'description' => "Test Description",
            'status' => TaskStatus::Pending->value,
            'priority' => TaskPriority::Normal->value,
        ];
        $anotherUser = User::factory()->create();
        $response = $this->actingAs($anotherUser)->post("/project/{$project->id}/task/create",$task);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('tasks', [
            'project_id' => $project->id,
            'title' => 'Test Task',
            'description' => 'Test Description',
        ]);
    }
    public function test_user_can_see_show_task()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $response = $this->actingAs($user)->get("/project/{$project->id}/task/show/{$task->id}");

        $response->assertStatus(200);
        $response->assertViewIs('projects.tasks.show');
        $response->assertSeeText([
            $task->title,
            $task->description,
            'Панель власника'
        ]);
    }
    public function test_another_user_cannot_see_show_task()
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $response = $this->actingAs($anotherUser)->get("/project/{$project->id}/task/show/{$task->id}");

        $response->assertStatus(403);
    }
    public function test_participant_can_see_show_task()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $participant = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $project->users()->attach($participant);
        $response = $this->actingAs($participant)->get("/project/{$project->id}/task/show/{$task->id}");

        $response->assertStatus(200);
        $response->assertViewIs('projects.tasks.show');
        $response->assertSeeText([
            $task->title,
            $task->description,
        ]);
        $response->assertDontSeeText([
            'Панель власника',
            'Ваш коментар:',
        ]);
    }
    public function test_user_can_see_edit_task()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $response = $this->actingAs($user)->get("/project/{$project->id}/task/{$task->id}/edit");

        $response->assertStatus(200);
        $response->assertViewIs('projects.tasks.edit');
        $response->assertSee([
            $task->title,
            $task->description,
        ]);
    }
    public function test_user_cannot_see_edit_another_task()
    {
        $user = User::factory()->create();
        $anotherProject = Project::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $task = Task::factory()->for($anotherProject)->create();
        $response = $this->actingAs($user)->get("/project/{$project->id}/task/{$task->id}/edit");

        $response->assertStatus(404);
    }
    public function test_participant_cannot_see_edit_task()
    {
        $user = User::factory()->create();
        $participant = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $project->users()->attach($participant);
        $response = $this->actingAs($participant)->get("/project/{$project->id}/task/{$task->id}/edit");

        $response->assertStatus(403);
    }
    public function test_user_can_do_update_task()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $newData = [
            'title' => "Test Task",
            'description' => "Test Description",
            'status' => TaskStatus::Pending->value,
            'priority' => TaskPriority::Normal->value,
        ];
        $response = $this->actingAs($user)->put("/project/{$project->id}/task/{$task->id}/edit", $newData);

        $response->assertStatus(302);
        $response->assertRedirect("/project/{$project->id}/task/show/{$task->id}");
        $this->assertDatabaseHas('tasks',[
            'id' => $task->id,
            'title' => $newData['title'],
            'description' => $newData['description'],
            'status' => $newData['status'],
            'priority' => $newData['priority'],
        ]);
    }
    public function test_participant_cannot_do_update_task()
    {
        $user = User::factory()->create();
        $participant = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $project->users()->attach($participant);
        $task = Task::factory()->for($project)->create();
        $newData = [
            'title' => "Test Task",
            'description' => "Test Description",
            'status' => TaskStatus::Pending->value,
            'priority' => TaskPriority::Normal->value,
        ];
        $response = $this->actingAs($participant)->put("/project/{$project->id}/task/{$task->id}/edit", $newData);

        $response->assertStatus(403);
        $this->assertDatabaseHas('tasks',[
            'id' => $task->id,
            'title' => $task->title,
            'description' => $task->description,
            'status' => $task->status,
            'priority' => $task->priority,
        ]);
    }
    public function test_user_can_do_delete_task()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $response = $this->actingAs($user)->delete("/project/{$project->id}/task/{$task->id}/delete");

        $response->assertStatus(302);
        $response->assertRedirect("/project/show/{$project->id}");
        $this->assertDatabaseMissing('tasks',[
            'id' => $task->id,
        ]);
    }
    public function test_participant_cannot_do_delete_task()
    {
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $participant = User::factory()->create();
        $project->users()->attach($participant);
        $task = Task::factory()->for($project)->create();
        $response = $this->actingAs($participant)->delete("/project/{$project->id}/task/{$task->id}/delete");

        $response->assertStatus(403);
        $this->assertDatabaseHas('tasks',[
            'id' => $task->id,
        ]);
    }
    public function test_user_can_do_invite_to_task()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $invitedUser = User::factory()->create();
        $project->users()->attach($invitedUser);
        $response = $this->actingAs($user)->post("/project/{$project->id}/task/{$task->id}/add", ['user_id' => $invitedUser->id]);

        $response->assertStatus(302);
        $response->assertRedirect("/project/{$project->id}/task/show/{$task->id}");
        $this->assertTrue(
            $task->users()->where('id', $invitedUser->id)->exists()
        );
    }
    public function test_user_cannot_do_invite_to_task_no_participant()
    {
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $invitedUser = User::factory()->create();
        $this->actingAs($user)->get("/project/{$project->id}/task/show/{$task->id}");
        $response = $this->actingAs($user)->post("/project/{$project->id}/task/{$task->id}/add", ['user_id' => $invitedUser->id]);

        $response->assertStatus(302);
        $response->assertRedirect("/project/{$project->id}/task/show/{$task->id}");
        $response->assertSessionHasErrors([
            'user_id' => 'Ви можете додавати до завдання тільки тих користувачів, які є учасниками проєкту.'
        ]);
        $this->assertFalse(
            $task->users()->where('id', $invitedUser->id)->exists()
        );
    }
    public function test_participant_cannot_do_invite_to_task()
    {
        $user = User::factory()->create();
        $participant = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $invitedUser = User::factory()->create();
        $project->users()->attach($invitedUser);
        $project->users()->attach($participant);
        $response = $this->actingAs($participant)->post("/project/{$project->id}/task/{$task->id}/add", ['user_id' => $invitedUser->id]);

        $response->assertStatus(403);
        $this->assertFalse(
            $task->users()->where('id', $invitedUser->id)->exists()
        );
    }
    public function test_user_can_do_kick_from_task()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $invitedUser = User::factory()->create();
        $project->users()->attach($invitedUser);
        $task->users()->attach($invitedUser);
        $response = $this->actingAs($user)->delete("/project/{$project->id}/task/{$task->id}/kick/{$invitedUser->id}");

        $response->assertStatus(302);
        $response->assertRedirect("/project/{$project->id}/task/show/{$task->id}");
        $this->assertFalse(
            $task->users()->where('id', $invitedUser->id)->exists()
        );
    }
    public function test_user_cannot_do_kick_from_task_no_participant()
    {
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $invitedUser = User::factory()->create();
        $project->users()->attach($invitedUser);
        $response = $this->actingAs($user)->delete("/project/{$project->id}/task/{$task->id}/kick/{$invitedUser->id}");

        $response->assertStatus(404);
        $this->assertFalse(
            $task->users()->where('id', $invitedUser->id)->exists()
        );
    }
    public function test_participant_cannot_do_kick_from_task()
    {
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $invitedUser = User::factory()->create();
        $participant = User::factory()->create();
        $project->users()->attach($invitedUser);
        $project->users()->attach($participant);
        $task->users()->attach($invitedUser);
        $task->users()->attach($participant);
        $response = $this->actingAs($participant)->delete("/project/{$project->id}/task/{$task->id}/kick/{$invitedUser->id}");

        $response->assertStatus(403);
        $this->assertTrue(
            $task->users()->where('id', $invitedUser->id)->exists()
        );
    }
}
