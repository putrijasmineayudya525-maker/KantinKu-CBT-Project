<?php

namespace Database\Factories;

use App\Models\PetugasP5;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PetugasP5>
 */
class PetugasP5Factory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'nis' => fake()->unique()->numerify('##########'),
            'rayon' => fake()->randomElement(['Cicurug', 'Ciawi', 'Cisarua']),
            'rombel' => fake()->randomElement(['PPLG X-1', 'PPLG X-2', 'TJKT X-1']),
        ];
    }
}
