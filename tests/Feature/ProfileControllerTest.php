<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_and_update_their_profile(): void
    {
        $user = User::factory()->create([
            'email' => 'student@smkwikrama.sch.id',
            'username' => 'student-one',
        ]);

        $response = $this->actingAs($user)->get(route('profile.show'));

        $response->assertOk()
            ->assertSeeText($user->name)
            ->assertSeeText($user->email)
            ->assertSeeText('siswa')
            ->assertSeeText('Keluar dari akun');

        $this->put(route('profile.update'), [
            'name' => 'Nama Baru',
            'username' => 'student-new',
            'email' => 'newstudent@smkwikrama.sch.id',
            'role' => 'admin',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'username' => 'student-new',
            'email' => 'newstudent@smkwikrama.sch.id',
            'role' => 'siswa',
        ]);
    }

    public function test_user_can_change_password_after_entering_the_current_password(): void
    {
        $user = User::factory()->create(['password' => 'current-password']);

        $response = $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'current-password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ]);

        $response->assertRedirect();
        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
    }

    public function test_user_can_upload_a_profile_avatar(): void
    {
        Storage::fake('public');
        $user = User::factory()->create([
            'email' => 'student@smkwikrama.sch.id',
            'username' => 'student-avatar',
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'avatar' => UploadedFile::fake()->image('avatar.png'),
        ]);

        $response->assertRedirect();
        $this->assertNotNull($user->fresh()->avatar);
        Storage::disk('public')->assertExists($user->fresh()->avatar);
    }

    public function test_user_avatar_is_shown_in_the_shared_navigation(): void
    {
        $user = User::factory()->create([
            'avatar' => 'avatars/profile-photo.png',
        ]);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk()
            ->assertSee(asset('storage/avatars/profile-photo.png'), false)
            ->assertSee('aria-label="Lihat profil '.$user->name.'"', false)
            ->assertDontSeeText('Keluar');
    }

    public function test_wrong_current_password_does_not_change_the_password(): void
    {
        $user = User::factory()->create(['password' => 'current-password']);

        $response = $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'wrong-password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ]);

        $response->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('current-password', $user->fresh()->password));
    }

    public function test_guest_is_redirected_to_login_from_profile(): void
    {
        $response = $this->get(route('profile.show'));

        $response->assertRedirect(route('login'));
    }
}
