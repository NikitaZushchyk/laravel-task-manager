<?php

namespace Tests\Feature\Users;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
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
    public function test_user_can_do_update_password(): void{
        $this->withoutExceptionHandling();
        $user=User::factory()->create([
            'password' => Hash::make('12345678')
        ]);

        $this->actingAs($user)->get('/profile/edit');
        $response = $this->actingAs($user)->patch('/password/update', [
            'current_password' => '12345678',
            'password' => '87654321',
            'password_confirmation' => '87654321',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/profile/edit');
        $user->refresh();

        $this->assertTrue(Hash::check('87654321', $user->password));
        $this->assertFalse(Hash::check('12345678', $user->password));
        $this->assertAuthenticated();
    }
    public function test_user_cannot_do_update_with_wrong_password(): void{
        $user=User::factory()->create([
            'password' => Hash::make('12345678')
        ]);

        $this->actingAs($user)->get('/profile/edit');
        $response = $this->actingAs($user)->patch('/password/update', [
            'current_password' => '12345678',
            'password' => '87654321',
            'password_confirmation' => '12434234',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/profile/edit');
        $user->refresh();
        $response->assertSessionHasErrors('password');

        $this->assertFalse(Hash::check('87654321', $user->password));
        $this->assertTrue(Hash::check('12345678', $user->password));
        $this->assertAuthenticated();
    }
    public function attribute_password_is_required_for_update_password(): void{
        $user=User::factory()->create([
            'password' => Hash::make('12345678')
        ]);

        $this->actingAs($user)->get('/profile/edit');
        $response = $this->actingAs($user)->patch('/password/update', [
            'current_password' => '12345678',
            'password' => '8765',
            'password_confirmation' => '8765',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/profile/edit');
        $user->refresh();
        $response->assertSessionHasErrors('password');

        $this->assertFalse(Hash::check('8765', $user->password));
        $this->assertTrue(Hash::check('12345678', $user->password));
        $this->assertAuthenticated();
    }
    public function test_user_cannot_do_update_with_wrong_current_password(): void{
        $user=User::factory()->create([
            'password' => Hash::make('12345678')
        ]);

        $this->actingAs($user)->get('/profile/edit');
        $response = $this->actingAs($user)->patch('/password/update', [
            'current_password' => '12345689',
            'password' => '87654321',
            'password_confirmation' => '87654321',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/profile/edit');
        $user->refresh();
        $response->assertSessionHasErrors('current_password');

        $this->assertFalse(Hash::check('87654321', $user->password));
        $this->assertTrue(Hash::check('12345678', $user->password));
        $this->assertAuthenticated();
    }
    public function test_user_can_do_update_avatar(): void{
        $this->withoutExceptionHandling();
        Storage::fake('public');
        $file = UploadedFile::fake()->image('avatar.jpg');
        $user=User::factory()->create();

        $this->actingAs($user)->get('/profile/edit');
        $response = $this->actingAs($user)->patch('avatar/update', [
            'avatar' => $file,
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/profile/edit');
        $user->refresh();
        $this->assertNotNull($user->avatar);
        $this->assertNotEquals('avatar.jpg', $user->avatar);

        Storage::disk('public')->assertExists($user->avatar);
    }
    public function test_user_cannot_do_update_avatar_with_wrong_file(): void{
        Storage::fake('public');
        $file = UploadedFile::fake()->create('document.txt', 100, 'text/plain');
        $oldAvatar = 'existing_avatar.jpg';
        $user = User::factory()->create([
            'avatar' => $oldAvatar
        ]);

        $this->actingAs($user)->get('/profile/edit');
        $response = $this->actingAs($user)->patch('avatar/update', [
            'avatar' => $file,
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/profile/edit');
        $response->assertSessionHasErrors('avatar');

        $user->refresh();
        $this->assertEquals($oldAvatar, $user->avatar);

        Storage::disk('public')->assertMissing($file->hashName());
    }
    public function test_user_can_do_delete_avatar(): void{
        $this->withoutExceptionHandling();
        Storage::fake('public');
        $oldAvatarPath = 'avatars/my_old_avatar.jpg';
        Storage::disk('public')->put($oldAvatarPath, 'fake-image-content');

        $user = User::factory()->create([
            'avatar' => $oldAvatarPath
        ]);
        Storage::disk('public')->assertExists($oldAvatarPath);

        $this->actingAs($user)->get('/profile/edit');
        $response = $this->actingAs($user)->delete('avatar/destroy');

        $response->assertStatus(302);
        $response->assertRedirect('/profile/edit');

        $user->refresh();
        $this->assertNull($user->avatar);

        Storage::disk('public')->assertMissing($oldAvatarPath);
    }
}
