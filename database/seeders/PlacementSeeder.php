<?php

namespace Database\Seeders;

use App\Models\Placement;
use Illuminate\Database\Seeder;

class PlacementSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Juara 1', 1, true], ['Juara 2', 2, true], ['Juara 3', 3, true],
            ['Best Paper', 4, true], ['Best Presentation', 5, true],
            ['Juara Harapan', 6, false], ['Finalis', 7, false],
        ];

        foreach ($data as [$name, $rank, $winner]) {
            Placement::create(['name' => $name, 'rank_order' => $rank, 'is_winner' => $winner]);
        }
    }
}
