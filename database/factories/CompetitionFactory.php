<?php

namespace Database\Factories;

use App\Models\CompetitionCategory;
use App\Models\Level;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompetitionFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-3 years', '-1 month');

        return [
            'level_id' => Level::query()->inRandomOrder()->value('id'),
            'category_id' => CompetitionCategory::query()->inRandomOrder()->value('id'),
            'name' => fake()->randomElement(['Hackathon', 'Business Plan Competition', 'UI/UX Design Challenge', 'Debate Championship', 'Data Science Cup', 'Film Festival', 'Startup Pitch']).' '.$start->format('Y'),
            'organizer' => fake()->randomElement(['Kemdikbudristek', 'Universitas Indonesia', 'ITS Surabaya', 'Google Developer Groups', 'Bank Indonesia', 'ASEAN Youth Forum']),
            'start_date' => $start,
            'end_date' => (clone $start)->modify('+'.fake()->numberBetween(0, 3).' days'),
        ];
    }
}
