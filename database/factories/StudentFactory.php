<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'study_program_id' => StudyProgram::query()->inRandomOrder()->value('id'),
            'nim' => '07'.fake()->unique()->numerify('##########'),
            'slug' => Str::slug(fake()->unique()->userName()),
            'headline' => fake()->randomElement(['UI/UX Enthusiast', 'Aspiring Software Engineer', 'Business Strategist', 'Visual Storyteller']),
            'bio' => fake()->sentence(18),
        ];
    }
}
