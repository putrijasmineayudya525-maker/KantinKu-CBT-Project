<?php

namespace Database\Factories;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Menu>
 */
class MenuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_menu' => fake()->words(2, true),
            'kategori' => fake()->randomElement(['Makanan', 'Minuman']),
            'kategori_id' => null,
            'harga' => fake()->numberBetween(5000, 50000),
            'stok' => fake()->numberBetween(1, 100),
            'jumlah_terjual' => 0,
            'status' => 'Tersedia',
            'foto' => null,
            'deskripsi' => fake()->sentence(),
            'is_new' => false,
        ];
    }
}
