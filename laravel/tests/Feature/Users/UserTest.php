<?php

namespace Tests\Feature\Users;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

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
    public function test_user_can_see_another_user()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $anotherUser = User::factory()->create([
            'email' => 'anotheremail@example.com',
            'name' => 'anotheruser',
        ]);
        $response = $this->actingAs($user)->get("/users/{$anotherUser->id}");

        $response->assertStatus(200);
        $response->assertViewIs('users.show');
        $response->assertSee([
            $anotherUser->name,
            $anotherUser->email,
        ]);
    }

    public function test_user_can_see_herself_he_redirected_to_the_home_page()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get("/users/{$user->id}");

        $response->assertStatus(302);
        $response->assertRedirect('/profile');
    }
    public function test_user_cannot_see_non_existent_user()
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get("/users/{2}");

        $response->assertStatus(404);
    }
}
