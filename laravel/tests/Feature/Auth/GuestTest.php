<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GuestTest extends TestCase
{
    use RefreshDatabase;
    public function test_guest_can_see_welcome(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('welcome');
        $response->assertSee('Ласкаво просимо до Project Manager');
    }
    public function test_guest_can_see_login(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
        $response->assertSee('Вхід в аккаунт');
    }
    public function test_guest_can_see_register(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertViewIs('auth.register');
        $response->assertSee('Створення нового акаунту');
    }
    public function test_guest_can_do_sign_in(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create([
            'name' => 'tester',
            'email' => 'test@example.com',
            'password' => Hash::make('super-secret-123')
        ]);

        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'super-secret-123'
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/main');
        $this->assertAuthenticated();
        $this->assertAuthenticatedAs($user);
    }
    public function test_guest_can_do_register(): void
    {
        $this->withoutExceptionHandling();
        $user = [
            'name' => 'tester',
            'email' => 'test@example.com',
            'password' => '12444buuue',
            'password_confirmation' => '12444buuue'
        ];
        $response = $this->post('/register', $user);

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'name' => 'tester'
        ]);
        $checkUser = User::where('email', 'test@example.com')->first();

        $response->assertStatus(302);
        $response->assertRedirect('/main');
        $this->assertAuthenticated();
        $this->assertAuthenticatedAs($checkUser);
    }
    public function test_user_cannot_login_with_wrong_email(): void
    {
        $user = User::factory()->create([
            'name' => 'tester',
            'email' => 'test@example.com',
            'password' => Hash::make('super-secret-123')
        ]);
        $this->get('/login');
        $response = $this->post('/login', [
            'email' => 'sadtest@example.com',
            'password' => 'super-secret-123'
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/login');
        $this->assertGuest();
    }
    public function test_user_cannot_register_with_wrong_email(): void
    {
        $user = User::factory()->create([
            'name' => 'tester',
            'email' => 'test@example.com',
            'password' => Hash::make('super-secret-123')
        ]);
        $this->get('/register');
        $response = $this->post('/register', [
            'name' => 'tester2',
            'email' => 'test@example.com',
            'password' => 'super-secret-234',
            'password_confirmation' => 'super-secret-234'
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/register');
        $this->assertGuest();
    }
    public function test_guest_cannot_see_main(): void
    {
        $response = $this->get('/main');

        $response->assertStatus(302);
        $response->assertRedirect('login');
    }
    public function test_guest_cannot_do_logout(): void
    {
        $response = $this->post('/logout');

        $response->assertStatus(302);
        $response->assertRedirect('login');
    }
}
