<?php

namespace Tests\Feature\Auth;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_user_can_see_main()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/main');

        $response->assertStatus(200);
        $response->assertViewIs('main');
        $response->assertSee('Ласкаво просимо, ' . $user->name);
    }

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

    public function test_auth_user_can_see_users()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $users = User::factory(10)->create();
        $response = $this->actingAs($user)->get('/users/');

        $response->assertStatus(200);
        $response->assertViewIs('users.users');
        $emails = $users->pluck('email')->toArray();
        $response->assertSeeText($emails);
    }

    public function test_auth_user_can_do_logout()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->post('/logout');

        $response->assertStatus(302);
        $response->assertRedirect('/');
        $this->assertGuest();
    }
    public function test_auth_user_cannot_see_login()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/login');

        $response->assertStatus(302);
        $response->assertRedirect('/main');
        $this->assertAuthenticated();
    }
    public function test_auth_user_cannot_see_register()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/register');

        $response->assertStatus(302);
        $response->assertRedirect('/main');
        $this->assertAuthenticated();
    }
    public function test_auth_user_cannot_do_login()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->post('/login',[
            'email' => $user->email,
            'password' => 'password'
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/main');
        $this->assertAuthenticated();
    }
    public function test_auth_user_cannot_do_register()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->post('/register',[
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'password',
            'password_confirmation' => 'password'
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/main');
        $this->assertAuthenticated();
    }
}
