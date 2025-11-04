<?php

namespace Tests\Feature\Users;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_see_profile_show(): void
    {
        $this->withoutExceptionHandling();
        $user=User::factory()->create();
        $response = $this->actingAs($user)->get('/profile/');

        $response->assertStatus(200);
        $response->assertViewIs('profile.show');
        $response->assertSee($user->name);
    }

    public function test_user_can_see_profile_edit(): void
    {
        $this->withoutExceptionHandling();
        $user=User::factory()->create();
        $response = $this->actingAs($user)->get('/profile/edit');

        $response->assertStatus(200);
        $response->assertViewIs('profile.edit');
        $response->assertSee($user->name);
    }

    public function test_user_can_do_profile_update(): void
    {
        $this->withoutExceptionHandling();
        $user=User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@test.com'
        ]);
        $newdata=[
            'name'=>'new name',
            'email'=>'newemail@test.com'
        ];
        $this->actingAs($user)->get('/profile/edit');
        $response = $this->actingAs($user)->patch('/profile/edit', $newdata);

        $response->assertStatus(302);
        $response->assertRedirect('/profile/edit');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => $newdata['name'],
            'email' => $newdata['email']
        ]);
        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
            'name' => 'Old Name',
            'email' => 'old@test.com'
        ]);
    }

    public function test_user_cannot_update_profile_with_wrong_email(): void
    {
        User::factory()->create([
            'name' => 'Second user',
            'email' => 'newemail@test.com'
        ]);
        $user=User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@test.com'
        ]);
        $newdata=[
            'name'=>'new name',
            'email'=>'newemail@test.com'
        ];
        $this->actingAs($user)->get('/profile/edit');
        $response = $this->actingAs($user)->patch('/profile/edit', $newdata);

        $response->assertStatus(302);
        $response->assertRedirect('/profile/edit');
        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
            'name' => $newdata['name'],
            'email' => $newdata['email']
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Old Name',
            'email' => 'old@test.com'
        ]);
    }

    public function test_user_can_do_delete_account(): void{
        $this->withoutExceptionHandling();
        $user=User::factory()->create([
            'password' => Hash::make('12345678')
        ]);
        $response = $this->actingAs($user)->delete('/profile/delete',[
            'password' => '12345678'
        ]);
        $response->assertStatus(302);
        $response->assertRedirect('/');
        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email
        ]);
        $this->assertGuest();
    }

    public function test_user_cannot_delete_account_with_wrong_password(): void{
        $this->withoutExceptionHandling();
        $user=User::factory()->create([
            'password' => Hash::make('12345678')
        ]);
        $this->actingAs($user)->get('/profile/edit');
        $response = $this->actingAs($user)->delete('/profile/delete',[
            'password' => '87654321'
        ]);
        $response->assertStatus(302);
        $response->assertRedirect('/profile/edit');
        $response->assertSessionHasErrors('password');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email
        ]);
        $this->assertAuthenticated();
    }
}
