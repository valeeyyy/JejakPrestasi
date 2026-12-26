<?php

namespace Database\Seeders;

use App\Models\CompetitionCategory;
use Illuminate\Database\Seeder;

class CompetitionCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Akademik', 'Non-akademik'] as $name) {
            CompetitionCategory::create(['name' => $name]);
        }
    }
}
