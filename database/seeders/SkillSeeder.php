<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = ['Laravel', 'UI/UX Design', 'Public Speaking', 'Teamwork', 'Data Analysis',
            'Business Model Canvas', 'Figma', 'Video Editing', 'Research', 'Leadership'];

        foreach ($skills as $name) {
            Skill::create(['name' => $name]);
        }
    }
}
