<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Announcement::firstOrCreate(
            ['title' => 'Informasi KantinKu'],
            [
                'body' => 'Informasi terbaru kantin akan ditampilkan di halaman ini.',
                'is_active' => true,
            ],
        );
    }
}
