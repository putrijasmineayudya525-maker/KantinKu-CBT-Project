<?php

namespace Tests\Feature;

use App\Models\PetugasP5;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetugasP5ControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_the_petugas_p5_list_and_add_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        PetugasP5::factory()->create([
            'nama' => 'Alya Putri',
            'nis' => '00987231',
            'rayon' => 'Cicurug',
            'rombel' => 'PPLG XI-1',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.petugas-p5.index'));

        $response->assertOk()
            ->assertSeeText('Data Petugas P5')
            ->assertSeeText('Alya Putri')
            ->assertSeeText('00987231')
            ->assertSeeText('Cicurug')
            ->assertSeeText('PPLG XI-1')
            ->assertSee(route('admin.petugas-p5.create'));
    }

    public function test_petugas_p5_text_is_escaped_in_the_admin_list(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        PetugasP5::factory()->create([
            'nama' => '<script>alert(1)</script>',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.petugas-p5.index'));

        $response->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_admin_can_create_a_petugas_p5_record(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.petugas-p5.store'), [
            'nama' => 'Alya Putri',
            'nis' => '00987231',
            'rayon' => 'Cicurug',
            'rombel' => 'PPLG XI-1',
        ]);

        $response->assertRedirect(route('admin.petugas-p5.index'));
        $this->assertDatabaseHas('petugas_p5', [
            'nama' => 'Alya Putri',
            'nis' => '00987231',
            'rayon' => 'Cicurug',
            'rombel' => 'PPLG XI-1',
        ]);
    }

    public function test_admin_can_update_and_delete_a_petugas_p5_record(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $petugasP5 = PetugasP5::factory()->create([
            'nis' => '00987231',
        ]);

        $response = $this->actingAs($admin)->put(
            route('admin.petugas-p5.update', $petugasP5),
            [
                'nama' => 'Alya Putri',
                'nis' => '00987231',
                'rayon' => 'Ciawi',
                'rombel' => 'PPLG XI-2',
            ],
        );

        $response->assertRedirect(route('admin.petugas-p5.index'));
        $this->assertDatabaseHas('petugas_p5', [
            'id' => $petugasP5->id,
            'nama' => 'Alya Putri',
            'nis' => '00987231',
            'rayon' => 'Ciawi',
            'rombel' => 'PPLG XI-2',
        ]);

        $response = $this->delete(route('admin.petugas-p5.destroy', $petugasP5));

        $response->assertRedirect(route('admin.petugas-p5.index'));
        $this->assertDatabaseMissing('petugas_p5', ['id' => $petugasP5->id]);
    }

    public function test_duplicate_nis_is_rejected_without_creating_a_record(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        PetugasP5::factory()->create(['nis' => '00987231']);

        $response = $this->actingAs($admin)->from(route('admin.petugas-p5.create'))
            ->post(route('admin.petugas-p5.store'), [
                'nama' => 'Petugas Duplikat',
                'nis' => '00987231',
                'rayon' => 'Ciawi',
                'rombel' => 'PPLG XI-2',
            ]);

        $response->assertRedirect(route('admin.petugas-p5.create'))
            ->assertSessionHasErrors('nis');
        $this->assertDatabaseCount('petugas_p5', 1);
    }

    public function test_student_cannot_manage_petugas_p5(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);

        $response = $this->actingAs($student)->get(route('admin.petugas-p5.index'));

        $response->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_from_petugas_p5(): void
    {
        $response = $this->get(route('admin.petugas-p5.index'));

        $response->assertRedirect(route('login'));
    }
}
