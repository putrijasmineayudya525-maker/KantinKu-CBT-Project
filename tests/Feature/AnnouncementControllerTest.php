<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnouncementControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_announcement_management(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.announcements'));

        $response->assertOk()
            ->assertSeeText('Tambah informasi')
            ->assertSeeText('Daftar informasi');
    }

    public function test_admin_can_create_announcement(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.announcements.store'), [
            'title' => 'Menu spesial hari ini',
            'body' => 'Ada menu baru di kantin.',
            'is_active' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('announcements', [
            'title' => 'Menu spesial hari ini',
            'body' => 'Ada menu baru di kantin.',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_edit_and_delete_announcement(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $announcement = Announcement::factory()->create();

        $this->actingAs($admin)
            ->put(route('admin.announcements.update', $announcement), [
                'title' => 'Jam kantin berubah',
                'body' => 'Kantin tutup lebih awal.',
                'is_active' => '0',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('announcements', [
            'id' => $announcement->id,
            'title' => 'Jam kantin berubah',
            'is_active' => false,
        ]);

        $this->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect();

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_home_only_displays_active_announcements_and_escapes_their_content(): void
    {
        Announcement::factory()->create([
            'title' => '<script>alert(1)</script>',
            'body' => '<img src=x onerror=alert(1)>',
            'is_active' => true,
        ]);
        Announcement::factory()->create([
            'title' => 'Informasi nonaktif',
            'is_active' => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSeeText('Informasi nonaktif');
    }

    public function test_student_cannot_create_announcement(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);

        $response = $this->actingAs($student)->post(route('admin.announcements.store'), [
            'title' => 'Tidak boleh',
            'body' => 'Tidak boleh ditambahkan siswa.',
            'is_active' => '1',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('announcements', 0);
    }
}
