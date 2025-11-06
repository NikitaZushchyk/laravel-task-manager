<?php

namespace Tests\Feature\Project;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_do_add_comment(): void
    {
        $this->withoutExceptionHandling();
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $comment = 'Test comment';
        $this->actingAs($owner)->get("/project/{$project->id}/task/show/{$task->id}");
        $response = $this->actingAs($owner)->post("/project/{$project->id}/task/{$task->id}/comment/add", ['content' =>  $comment]);

        $response->assertStatus(302);
        $response->assertRedirect("/project/{$project->id}/task/show/{$task->id}");
        $this->assertDatabaseHas('comments', [
            'task_id' => $task->id,
            'user_id' => $owner->id,
            'content' => $comment,
        ]);
    }
    public function test_participant_can_do_add_comment(): void
    {
        $this->withoutExceptionHandling();
        $owner = User::factory()->create();
        $participant = User::factory()->create();
        $project = Project::factory()->for($owner,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $project->users()->attach($participant);
        $task->users()->attach($participant);
        $comment = 'Test comment';
        $this->actingAs($participant)->get("/project/{$project->id}/task/show/{$task->id}");
        $response = $this->actingAs($participant)->post("/project/{$project->id}/task/{$task->id}/comment/add", ['content' =>  $comment]);

        $response->assertStatus(302);
        $response->assertRedirect("/project/{$project->id}/task/show/{$task->id}");
        $this->assertDatabaseHas('comments', [
            'task_id' => $task->id,
            'user_id' => $participant->id,
            'content' => $comment,
        ]);
    }
    public function test_no_participant_cannot_do_add_comment(): void
    {
        $owner = User::factory()->create();
        $participant = User::factory()->create();
        $project = Project::factory()->for($owner,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $project->users()->attach($participant);
        $comment = 'Test comment';
        $this->actingAs($participant)->get("/project/{$project->id}/task/show/{$task->id}");
        $response = $this->actingAs($participant)->post("/project/{$project->id}/task/{$task->id}/comment/add", ['content' =>  $comment]);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('comments', [
            'task_id' => $task->id,
            'user_id' => $participant->id,
            'content' => $comment,
        ]);
    }
    public function test_owner_can_do_delete_any_comment(): void
    {
        $this->withoutExceptionHandling();
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $participant = User::factory()->create();
        $project->users()->attach($participant);
        $task->users()->attach($participant);
        $comment = Comment::factory()->for($task)->for($participant)->create();
        $this->actingAs($owner)->get("/project/{$project->id}/task/show/{$task->id}");
        $response = $this->actingAs($owner)->delete("/project/{$project->id}/task/{$task->id}/comment/delete/{$comment->id}");

        $response->assertStatus(302);
        $response->assertRedirect("/project/{$project->id}/task/show/{$task->id}");
        $this->assertDatabaseMissing('comments', [
            'task_id' => $task->id,
            'user_id' => $participant->id,
            'content' => $comment->content,
        ]);
    }
    public function test_participant_can_do_delete_own_comment(): void
    {
        $this->withoutExceptionHandling();
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $participant = User::factory()->create();
        $project->users()->attach($participant);
        $task->users()->attach($participant);
        $comment = Comment::factory()->for($task)->for($participant)->create();
        $this->actingAs($participant)->get("/project/{$project->id}/task/show/{$task->id}");
        $response = $this->actingAs($participant)->delete("/project/{$project->id}/task/{$task->id}/comment/delete/{$comment->id}");

        $response->assertStatus(302);
        $response->assertRedirect("/project/{$project->id}/task/show/{$task->id}");
        $this->assertDatabaseMissing('comments', [
            'task_id' => $task->id,
            'user_id' => $participant->id,
            'content' => $comment->content,
        ]);
    }
    public function test_participant_cannot_do_delete_no_own_comment(): void
    {
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner,'owner')->create();
        $task = Task::factory()->for($project)->create();
        $participant = User::factory()->create();
        $project->users()->attach($participant);
        $task->users()->attach($participant);
        $comment = Comment::factory()->for($task)->for($owner)->create();
        $this->actingAs($participant)->get("/project/{$project->id}/task/show/{$task->id}");
        $response = $this->actingAs($participant)->delete("/project/{$project->id}/task/{$task->id}/comment/delete/{$comment->id}");

        $response->assertStatus(302);
        $response->assertRedirect("/project/{$project->id}/task/show/{$task->id}");
        $this->assertDatabaseHas('comments', [
            'task_id' => $task->id,
            'user_id' => $owner->id,
            'content' => $comment->content,
        ]);
    }
}
