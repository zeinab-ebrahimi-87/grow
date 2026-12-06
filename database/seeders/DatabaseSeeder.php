<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // فراخوانی Seeder دستاوردها
        $this->call([
            AchievementSeeder::class,
        ]);
    }
}