<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'jasmine@admin.sch.id'],
            [
                'name' => 'Jasmine',
                'username' => 'jasmine',
                'password' => 'KantinKuAdmin#2026',
                'role' => 'admin',
            ]
        );
    }
}
