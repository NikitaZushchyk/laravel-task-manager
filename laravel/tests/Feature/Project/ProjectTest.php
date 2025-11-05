<?php

namespace Tests\Feature\Project;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_user_can_see_projects()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->has(Project::factory(5))->create();
        $response = $this->actingAs($user)->get('/project/');

        $response->assertStatus(200);
        $response->assertViewIs('projects.index');
        $titles = $user->projects()->pluck('title')->toArray();
        $response->assertSeeText($titles);
    }

    public function test_user_can_see_create_project()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/project/create');

        $response->assertStatus(200);
        $response->assertViewIs('projects.create');
    }

    public function test_user_can_do_create_project()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $project = [
            'title' => "Test Project",
            'description' => "Test Description",
        ];
        $response = $this->actingAs($user)->post('/project/create', $project);

        $response->assertStatus(302);
        $response->assertRedirect('/project');
        $this->assertDatabaseHas('projects', [
            'user_id' => $user->id,
            'title' => 'Test Project',
            'description' => 'Test Description',
        ]);
    }

    public function test_user_cannot_do_create_project_without_title()
    {
        $user = User::factory()->create();
        $project = [
            'description' => "Test Description",
        ];
        $this->actingAs($user)->get('/project/create');
        $response = $this->actingAs($user)->post('/project/create', $project);

        $response->assertStatus(302);
        $response->assertRedirect('/project/create');
        $this->assertDatabaseMissing('projects', [
            'user_id' => $user->id,
            'title' => 'Test Project',
            'description' => 'Test Description',
        ]);
    }

    public function test_auth_user_can_see_project()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create([
            'title' => "Test Project",
            'description' => "Test Description"
        ]);
        $response = $this->actingAs($user)->get("/project/show/{$project->id}");

        $response->assertStatus(200);
        $response->assertViewIs('projects.show');
        $response->assertSeeText([
            $project->title,
            $project->description,
        ]);
    }
    public function test_auth_user_cannot_see_another_user_project()
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $project = Project::factory()->for($anotherUser,'owner')->create([
            'title' => "Test Project",
            'description' => "Test Description"
        ]);
        $response = $this->actingAs($user)->get("/project/show/{$project->id}");

        $response->assertStatus(403);
    }
    public function test_auth_user_cannot_see_non_existent_project()
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get("/project/show/{2}");

        $response->assertStatus(404);
    }
    public function test_participant_user_can_see_project()
    {
        $this->withoutExceptionHandling();
        $owner = User::factory()->create();
        $participant = User::factory()->create();

        $project = Project::factory()->for($owner, 'owner')->create();

        $project->users()->attach($participant);
        $response = $this->actingAs($participant)->get("/project/show/{$project->id}");

        $response->assertStatus(200);
        $response->assertViewIs('projects.show');
        $response->assertSeeText([
            $project->title,
            $project->description,
        ]);
    }

}
