<?php

namespace Tests\Feature;

use App\Models\TemporaryAdminAccess;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_does_not_promise_online_orders_or_pickup(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertDontSeeText('Pesan online')
            ->assertDontSeeText('Ambil di kantin');
    }

    public function test_custom_category_management_page_is_no_longer_available(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/kategori');

        $response->assertNotFound();
    }

    public function test_only_an_admin_can_view_the_user_management_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@admin.sch.id',
        ]);
        $petugas = User::factory()->create([
            'role' => 'siswa',
            'email' => 'petugas@smkwikrama.sch.id',
        ]);
        TemporaryAdminAccess::factory()->create([
            'user_id' => $petugas->id,
            'granted_by' => $admin->id,
            'expires_at' => now()->addHour(),
        ]);

        $adminResponse = $this->actingAs($admin)->get(route('admin.pengguna'));

        $adminResponse->assertOk()
            ->assertSeeText('Pengguna');

        $petugasResponse = $this->actingAs($petugas)->get(route('admin.pengguna'));

        $petugasResponse->assertForbidden();
    }
}
