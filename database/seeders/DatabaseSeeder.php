<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            FacultySeeder::class,
            LecturerSeeder::class,
            LevelSeeder::class,
            CompetitionCategorySeeder::class,
            PlacementSeeder::class,
            SkillSeeder::class,
            UserSeeder::class,
            AchievementSeeder::class,
        ]);
    }
}
