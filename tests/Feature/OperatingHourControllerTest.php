<?php

namespace Tests\Feature;

use App\Models\OperatingHour;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperatingHourControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_the_weekly_schedule_editor(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'avatar' => 'avatars/admin-photo.png',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.operating-hours'));

        $response->assertOk()
            ->assertSeeText('Jam Operasional')
            ->assertSeeText('Senin')
            ->assertSeeText('Minggu')
            ->assertSee(asset('storage/avatars/admin-photo.png'), false)
            ->assertDontSeeText('Keluar');
    }

    public function test_admin_can_save_operating_hours_for_the_full_week(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $hours = [];

        foreach (range(1, 7) as $day) {
            $hours[$day] = [
                'is_closed' => $day === 7 ? '1' : '0',
                'open_time' => '07:30',
                'close_time' => '15:00',
            ];
        }

        $response = $this->actingAs($admin)->put(route('admin.operating-hours.update'), [
            'hours' => $hours,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('operating_hours', [
            'day_of_week' => 1,
            'open_time' => '07:30',
            'close_time' => '15:00',
            'is_closed' => false,
        ]);
        $this->assertDatabaseHas('operating_hours', [
            'day_of_week' => 7,
            'open_time' => null,
            'close_time' => null,
            'is_closed' => true,
        ]);
    }

    public function test_home_shows_open_when_the_current_time_is_inside_the_schedule(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-07 08:00:00'));
        OperatingHour::factory()->create([
            'day_of_week' => 1,
            'open_time' => '07:30:00',
            'close_time' => '15:00:00',
            'is_closed' => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSeeText('Buka')
            ->assertSeeText('07:30–15:00');
    }

    public function test_home_shows_closed_at_the_closing_time(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-07 15:00:00'));
        OperatingHour::factory()->create([
            'day_of_week' => 1,
            'open_time' => '07:30:00',
            'close_time' => '15:00:00',
            'is_closed' => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()->assertSeeText('Tutup');
    }

    public function test_student_cannot_manage_operating_hours(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);

        $response = $this->actingAs($student)->get(route('admin.operating-hours'));

        $response->assertForbidden();
    }

    public function test_invalid_time_order_does_not_save_any_operating_hours(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $hours = [];

        foreach (range(1, 7) as $day) {
            $hours[$day] = [
                'is_closed' => '0',
                'open_time' => $day === 1 ? '15:00' : '07:30',
                'close_time' => $day === 1 ? '07:30' : '15:00',
            ];
        }

        $response = $this->actingAs($admin)->put(route('admin.operating-hours.update'), [
            'hours' => $hours,
        ]);

        $response->assertSessionHasErrors('hours.1.close_time');
        $this->assertDatabaseCount('operating_hours', 0);
    }
}
