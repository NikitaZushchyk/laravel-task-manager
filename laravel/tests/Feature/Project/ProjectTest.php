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
        $titles = $user->projects->pluck('title')->toArray();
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
        $response->assertSessionHasErrors('title');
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
        $response->assertSee('Редагувати проєкт');
        $response->assertSee('Додати користувача');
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
        $response->assertDontSee('Редагувати проєкт');
        $response->assertDontSee('Додати користувача');
    }
    public function test_auth_user_can_see_project_edit()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $response = $this->actingAs($user)->get("/project/{$project->id}/edit");

        $response->assertStatus(200);
        $response->assertViewIs('projects.edit');
    }
    public function test_auth_user_cannot_see_another_user_project_edit()
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $project = Project::factory()->for($anotherUser,'owner')->create();
        $response = $this->actingAs($user)->get("/project/{$project->id}/edit");

        $response->assertStatus(403);
    }
    public function test_participant_user_cannot_see_project_edit()
    {
        $owner = User::factory()->create();
        $participant = User::factory()->create();

        $project = Project::factory()->for($owner, 'owner')->create();

        $project->users()->attach($participant);
        $response = $this->actingAs($participant)->get("/project/{$project->id}/edit");

        $response->assertStatus(403);
    }
    public function test_auth_user_can_do_project_update()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $newData = [
            'title' => "Test Project",
            'description' => "Test Description",
        ];
        $response = $this->actingAs($user)->put("/project/{$project->id}/edit", $newData);

        $response->assertStatus(302);
        $response->assertRedirect('project/show/'.$project->id);
        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => 'Test Project',
            'description' => 'Test Description',
        ]);
    }
    public function test_another_user_cannot_do_project_update()
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $project = Project::factory()->for($anotherUser,'owner')->create();
        $newData = [
            'title' => "Test Project",
            'description' => "Test Description",
        ];
        $response = $this->actingAs($user)->put("/project/{$project->id}/edit", $newData);

        $response->assertStatus(403);
        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => $project->title,
            'description' => $project->description,
        ]);
    }
    public function test_participant_user_cannot_do_project_update()
    {
        $owner = User::factory()->create();
        $participant = User::factory()->create();
        $project = Project::factory()->for($owner, 'owner')->create();
        $newData = [
            'title' => "Test Project",
            'description' => "Test Description",
        ];
        $project->users()->attach($participant);

        $response = $this->actingAs($participant)->put("/project/{$project->id}/edit", $newData);

        $response->assertStatus(403);
        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => $project->title,
            'description' => $project->description,
        ]);
    }
    public function test_auth_user_can_do_project_delete()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $response = $this->actingAs($user)->delete("/project/{$project->id}/delete");

        $response->assertStatus(302);
        $response->assertRedirect('/project/');
        $this->assertDatabaseMissing('projects', [
            'id' => $project->id,
            'title' => $project->title,
            'description' => $project->description,
        ]);
    }
    public function test_another_user_cannot_do_project_delete()
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $project = Project::factory()->for($anotherUser,'owner')->create();
        $response = $this->actingAs($user)->delete("/project/{$project->id}/delete");

        $response->assertStatus(403);
        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => $project->title,
            'description' => $project->description,
        ]);
    }
    public function test_participant_user_cannot_do_project_delete()
    {
        $owner = User::factory()->create();
        $participant = User::factory()->create();
        $project = Project::factory()->for($owner, 'owner')->create();
        $project->users()->attach($participant);

        $response = $this->actingAs($participant)->delete("/project/{$project->id}/delete");

        $response->assertStatus(403);
        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => $project->title,
            'description' => $project->description,
        ]);
    }
    public function test_auth_user_can_do_project_invite()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $this->actingAs($user)->get('project/show/'.$project->id);
        $response = $this->actingAs($user)->post("/project/{$project->id}/add", ['email' => $anotherUser->email]);

        $response->assertStatus(302);
        $response->assertRedirect('project/show/'.$project->id);
        $this->assertTrue(
            $project->users()->where('id', $anotherUser->id)->exists()
        );
    }
    public function test_another_user_cannot_do_project_invite()
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $invitedUser = User::factory()->create();
        $project = Project::factory()->for($anotherUser,'owner')->create();
        $response = $this->actingAs($user)->post("/project/{$project->id}/add", ['email' => $invitedUser->email]);

        $response->assertStatus(403);
        $this->assertFalse(
            $project->users()->where('id', $invitedUser->id)->exists()
        );
    }
    public function test_participant_user_cannot_do_project_invite()
    {
        $owner = User::factory()->create();
        $participant = User::factory()->create();
        $project = Project::factory()->for($owner, 'owner')->create();
        $project->users()->attach($participant);
        $invitedUser = User::factory()->create();

        $response = $this->actingAs($participant)->post("/project/{$project->id}/add", ['email' => $invitedUser->email]);

        $response->assertStatus(403);
        $this->assertFalse(
            $project->users()->where('id', $invitedUser->id)->exists()
        );
    }
    public function test_auth_user_can_do_project_kick()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $project->users()->attach($anotherUser);
        $this->actingAs($user)->get('project/show/'.$project->id);
        $response = $this->actingAs($user)->delete("/project/{$project->id}/kick/{$anotherUser->id}");

        $response->assertStatus(302);
        $response->assertRedirect('project/show/'.$project->id);
        $this->assertFalse(
            $project->users()->where('id', $anotherUser->id)->exists()
        );
    }
    public function test_another_user_cannot_do_project_kick()
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $invitedUser = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $project->users()->attach($invitedUser);
        $response = $this->actingAs($anotherUser)->delete("/project/{$project->id}/kick/{$invitedUser->id}");

        $response->assertStatus(403);
        $this->assertTrue(
            $project->users()->where('id', $invitedUser->id)->exists()
        );
    }
    public function test_participant_user_cannot_do_project_kick()
    {
        $owner = User::factory()->create();
        $participant = User::factory()->create();
        $invitedUser = User::factory()->create();
        $project = Project::factory()->for($owner,'owner')->create();
        $project->users()->attach($invitedUser);
        $project->users()->attach($participant);
        $response = $this->actingAs($participant)->delete("/project/{$project->id}/kick/{$invitedUser->id}");

        $response->assertStatus(403);
        $this->assertTrue(
            $project->users()->where('id', $invitedUser->id)->exists()
        );
    }
    public function test_user_cannot_do_project_kick_non_participant()
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $invitedUser = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $project->users()->attach($invitedUser);
        $response = $this->actingAs($user)->delete("/project/{$project->id}/kick/{$anotherUser->id}");

        $response->assertStatus(404);
        $this->assertFalse(
            $project->users()->where('id', $anotherUser->id)->exists()
        );
    }
    public function test_user_cannot_do_project_kick_herself()
    {
        $user = User::factory()->create();
        $project = Project::factory()->for($user,'owner')->create();
        $this->actingAs($user)->get('project/show/'.$project->id);
        $response = $this->actingAs($user)->delete("/project/{$project->id}/kick/{$user->id}");

        $response->assertStatus(404);
    }
}
