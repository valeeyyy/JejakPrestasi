<?php

namespace Database\Seeders;

use App\Models\Level;
use Illuminate\Database\Seeder;

class LevelSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Regional' => 1, 'Nasional' => 2, 'Internasional' => 3] as $name => $order) {
            Level::create(['name' => $name, 'sort_order' => $order]);
        }
    }
}
