<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\TemporaryAdminAccess;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TemporaryPetugasControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_petugas_account_that_expires_at_midnight(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-02 10:00:00', 'UTC'));
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.petugas-kantin.create'))
            ->assertOk()
            ->assertSeeText('Tambah Akun Petugas Kantin')
            ->assertSeeText('Email untuk login');

        $response = $this->post(route('admin.petugas-kantin.store'), [
            'name' => 'Petugas Kantin',
            'email' => 'petugas.kantin@example.test',
            'password' => 'temporary-password',
            'password_confirmation' => 'temporary-password',
        ]);

        $response->assertRedirect(route('admin.petugas-kantin.index'));

        $petugas = User::query()->where('email', 'petugas.kantin@example.test')->firstOrFail();
        $this->assertSame('siswa', $petugas->role);
        $this->assertTrue(Hash::check('temporary-password', $petugas->password));
        $this->assertDatabaseHas('temporary_admin_accesses', [
            'user_id' => $petugas->id,
            'granted_by' => $admin->id,
            'expires_at' => '2026-12-02 17:00:00',
        ]);

        $this->get(route('admin.petugas-kantin.index'))
            ->assertOk()
            ->assertSeeText('Akses Petugas Kantin')
            ->assertSeeText('petugas.kantin@example.test')
            ->assertSeeText('1 dari 2');
    }

    public function test_admin_cannot_create_a_third_active_petugas_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        foreach (range(1, 2) as $number) {
            $user = User::factory()->create();
            $this->grantAccess($user, $admin, now()->addHour());
        }

        $response = $this->actingAs($admin)
            ->from(route('admin.petugas-kantin.create'))
            ->post(route('admin.petugas-kantin.store'), [
                'name' => 'Petugas Ketiga',
                'email' => 'petugas.ketiga@example.test',
                'password' => 'temporary-password',
                'password_confirmation' => 'temporary-password',
            ]);

        $response->assertRedirect(route('admin.petugas-kantin.create'))
            ->assertSessionHasErrors('capacity');
        $this->assertDatabaseCount('temporary_admin_accesses', 2);
        $this->assertDatabaseMissing('users', ['email' => 'petugas.ketiga@example.test']);
    }

    public function test_admin_cannot_open_create_form_when_two_petugas_accounts_are_active(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        foreach (range(1, 2) as $number) {
            $user = User::factory()->create();
            $this->grantAccess($user, $admin, now()->addHour());
        }

        $response = $this->actingAs($admin)->get(route('admin.petugas-kantin.create'));

        $response->assertRedirect(route('admin.petugas-kantin.index'))
            ->assertSessionHas('warning', 'Batas dua akun petugas aktif sudah tercapai.');
    }

    public function test_active_petugas_can_update_stock_but_cannot_access_other_admin_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create([
            'email' => 'petugas@example.test',
            'password' => 'temporary-password',
        ]);
        $this->grantAccess($petugas, $admin, now()->addHour());
        $menu = Menu::factory()->create(['stok' => 5]);

        $loginResponse = $this->post(route('login.process'), [
            'login' => $petugas->email,
            'password' => 'temporary-password',
        ]);

        $loginResponse->assertRedirect(route('admin.stok'));
        $this->get(route('admin.stok'))
            ->assertOk()
            ->assertSeeText('Kelola Stok')
            ->assertDontSeeText('Dashboard')
            ->assertDontSeeText('Akses Petugas');

        $this->post(route('admin.stok.tambah'), [
            'menu_id' => $menu->id,
            'jumlah_stok' => 3,
        ])->assertRedirect(route('admin.stok'));
        $this->assertDatabaseHas('menus', ['id' => $menu->id, 'stok' => 8]);

        $this->put(route('admin.stok.update', $menu->id), ['stok' => 2])
            ->assertRedirect(route('admin.stok'));
        $this->assertDatabaseHas('menus', [
            'id' => $menu->id,
            'stok' => 2,
            'status' => 'Tersedia',
        ]);

        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_petugas_access_expires_at_midnight_and_account_remains_a_student(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-03 00:00:00', 'Asia/Jakarta'));
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create([
            'email' => 'expired.petugas@example.test',
            'password' => 'temporary-password',
        ]);
        $this->grantAccess($petugas, $admin, CarbonImmutable::parse('2026-12-03 00:00:00', 'Asia/Jakarta'));

        $loginResponse = $this->post(route('login.process'), [
            'login' => $petugas->email,
            'password' => 'temporary-password',
        ]);

        $loginResponse->assertRedirect(route('home'));
        $this->get(route('admin.stok'))->assertForbidden();
        $this->assertSame('siswa', $petugas->fresh()->role);
        $this->get(route('home'))->assertOk();
    }

    public function test_admin_can_revoke_petugas_access_without_deleting_the_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create();
        $access = $this->grantAccess($petugas, $admin, now()->addHour());

        $response = $this->actingAs($admin)->delete(route('admin.petugas-kantin.destroy', $access));

        $response->assertRedirect(route('admin.petugas-kantin.index'));
        $this->assertDatabaseHas('users', ['id' => $petugas->id]);
        $this->assertFalse($petugas->fresh()->hasActiveTemporaryAdminAccess());
    }

    public function test_expired_accounts_do_not_count_toward_the_active_limit(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $expiredPetugas = User::factory()->create();
        $this->grantAccess($expiredPetugas, $admin, now()->subSecond());

        $response = $this->actingAs($admin)->post(route('admin.petugas-kantin.store'), [
            'name' => 'Petugas Baru',
            'email' => 'petugas.baru@example.test',
            'password' => 'temporary-password',
            'password_confirmation' => 'temporary-password',
        ]);

        $response->assertRedirect(route('admin.petugas-kantin.index'));
        $this->assertDatabaseHas('users', ['email' => 'petugas.baru@example.test']);
        $this->assertDatabaseCount('temporary_admin_accesses', 2);
    }

    public function test_regular_student_cannot_manage_temporary_petugas_accounts(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);

        $response = $this->actingAs($student)->get(route('admin.petugas-kantin.index'));

        $response->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_from_stock_management(): void
    {
        $response = $this->get(route('admin.stok'));

        $response->assertRedirect(route('login'));
    }

    private function grantAccess(User $user, User $admin, CarbonInterface $expiresAt): TemporaryAdminAccess
    {
        return TemporaryAdminAccess::create([
            'user_id' => $user->id,
            'granted_by' => $admin->id,
            'expires_at' => CarbonImmutable::instance($expiresAt)->utc(),
        ]);
    }
}
