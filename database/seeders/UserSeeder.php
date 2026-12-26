<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Admin Student Affairs',
            'email' => 'admin@jejakprestasi.test',
        ]);

        $demo = User::factory()->create([
            'name' => 'Marsha Valerie Wibowo',
            'email' => 'valerie@student.jejakprestasi.test',
        ]);
        Student::factory()->create([
            'user_id' => $demo->id,
            'study_program_id' => StudyProgram::where('name', 'Informatika')->value('id'),
            'nim' => '0706012510001',
            'slug' => 'marsha-valerie',
            'headline' => 'Aspiring Software Engineer',
        ]);

        Student::factory()->count(14)->create();
    }
}
