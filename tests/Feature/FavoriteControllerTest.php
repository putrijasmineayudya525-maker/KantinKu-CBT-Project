<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriteControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_add_a_menu_to_favorites_once_and_see_it_on_profile(): void
    {
        $user = User::factory()->create();
        $menu = Menu::factory()->create(['nama_menu' => 'Nasi Goreng Kantin']);

        $this->actingAs($user)
            ->post(route('favorites.store', $menu))
            ->assertRedirect();
        $this->post(route('favorites.store', $menu))->assertRedirect();

        $this->assertDatabaseCount('menu_favorites', 1);
        $this->get(route('profile.show'))
            ->assertOk()
            ->assertSeeText('Nasi Goreng Kantin')
            ->assertSeeText('1');
    }

    public function test_user_can_remove_a_menu_from_favorites(): void
    {
        $user = User::factory()->create();
        $menu = Menu::factory()->create();
        $user->favoriteMenus()->attach($menu);

        $response = $this->actingAs($user)->delete(route('favorites.destroy', $menu));

        $response->assertRedirect();
        $this->assertDatabaseCount('menu_favorites', 0);
    }

    public function test_guest_is_redirected_to_login_when_adding_a_favorite(): void
    {
        $menu = Menu::factory()->create();

        $response = $this->post(route('favorites.store', $menu));

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('menu_favorites', 0);
    }
}
