<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuReview;
use App\Models\User;
use Illuminate\Database\Seeder;

class MenuReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $menu = Menu::query()->first();
        $user = User::query()->where('role', 'siswa')->first();

        if ($menu === null || $user === null) {
            return;
        }

        MenuReview::firstOrCreate(
            ['user_id' => $user->id, 'menu_id' => $menu->id],
            ['rating' => 5, 'body' => 'Menu ini layak dicoba.'],
        );
    }
}
