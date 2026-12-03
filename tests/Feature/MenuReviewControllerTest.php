<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\MenuReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuReviewControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_rate_and_review_a_menu(): void
    {
        $user = User::factory()->create();
        $menu = Menu::factory()->create();

        $response = $this->actingAs($user)->post(route('menu.reviews.store', $menu), [
            'rating' => 5,
            'body' => 'Rasanya enak dan porsinya pas.',
        ]);

        $response->assertRedirect(route('menu.detail', $menu));
        $this->assertDatabaseHas('menu_reviews', [
            'user_id' => $user->id,
            'menu_id' => $menu->id,
            'rating' => 5,
            'body' => 'Rasanya enak dan porsinya pas.',
        ]);

        $this->get(route('menu.detail', $menu))
            ->assertOk()
            ->assertSeeText('5.0 dari 5')
            ->assertSeeText('Rasanya enak dan porsinya pas.');
    }

    public function test_user_can_edit_and_delete_their_own_review(): void
    {
        $user = User::factory()->create();
        $menu = Menu::factory()->create();
        $review = MenuReview::factory()->for($user)->for($menu)->create();

        $this->actingAs($user)
            ->put(route('menu.reviews.update', $review), [
                'rating' => 3,
                'body' => 'Setelah dicoba, rasanya cukup enak.',
            ])
            ->assertRedirect(route('menu.detail', $menu));

        $this->assertDatabaseHas('menu_reviews', [
            'id' => $review->id,
            'rating' => 3,
            'body' => 'Setelah dicoba, rasanya cukup enak.',
        ]);

        $this->delete(route('menu.reviews.destroy', $review))
            ->assertRedirect(route('menu.detail', $menu));

        $this->assertDatabaseMissing('menu_reviews', ['id' => $review->id]);
    }

    public function test_user_cannot_edit_another_users_review(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();
        $review = MenuReview::factory()->for($owner)->create();

        $response = $this->actingAs($anotherUser)->put(route('menu.reviews.update', $review), [
            'rating' => 1,
            'body' => 'Ulasan diubah.',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseHas('menu_reviews', [
            'id' => $review->id,
            'user_id' => $owner->id,
        ]);
    }

    public function test_user_cannot_delete_another_users_review(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();
        $review = MenuReview::factory()->for($owner)->create();

        $response = $this->actingAs($anotherUser)->delete(route('menu.reviews.destroy', $review));

        $response->assertForbidden();
        $this->assertDatabaseHas('menu_reviews', [
            'id' => $review->id,
            'user_id' => $owner->id,
        ]);
    }

    public function test_invalid_rating_does_not_create_a_review(): void
    {
        $user = User::factory()->create();
        $menu = Menu::factory()->create();

        $response = $this->actingAs($user)->post(route('menu.reviews.store', $menu), [
            'rating' => 6,
            'body' => 'Rating ini di luar rentang.',
        ]);

        $response->assertSessionHasErrors('rating');
        $this->assertDatabaseCount('menu_reviews', 0);
    }

    public function test_guest_is_redirected_to_login_when_submitting_a_review(): void
    {
        $menu = Menu::factory()->create();

        $response = $this->post(route('menu.reviews.store', $menu), [
            'rating' => 4,
            'body' => 'Ulasan untuk menu.',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('menu_reviews', 0);
    }
}
