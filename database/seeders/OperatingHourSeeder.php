<?php

namespace Database\Seeders;

use App\Models\OperatingHour;
use Illuminate\Database\Seeder;

class OperatingHourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (range(1, 7) as $day) {
            OperatingHour::firstOrCreate(
                ['day_of_week' => $day],
                ['open_time' => null, 'close_time' => null, 'is_closed' => true],
            );
        }
    }
}
