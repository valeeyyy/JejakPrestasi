<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\Competition;
use App\Models\Lecturer;
use App\Models\Placement;
use App\Models\Skill;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $demoStudent = Student::where('slug', 'marsha-valerie')->first();
        $otherStudents = Student::whereKeyNot($demoStudent->id)->get();
        $placements = Placement::all();
        $lecturers = Lecturer::all();
        $skills = Skill::all();
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $statuses = ['approved', 'pending', 'revision', 'rejected', 'approved', 'approved'];

        foreach (range(0, 23) as $index) {
            $competition = Competition::factory()->create();
            $status = $statuses[$index % count($statuses)];
            $isVerified = $status !== 'pending';
            $team = $otherStudents->random(fake()->numberBetween(1, 3));

            if ($index < 4) {
                $team = $team->prepend($demoStudent);
            }

            $achievement = Achievement::create([
                'competition_id' => $competition->id,
                'created_by' => $team->first()->user_id,
                'updated_by' => $team->first()->user_id,
                'verified_by' => $isVerified ? $admin->id : null,
                'verified_at' => $isVerified ? $competition->end_date->copy()->addDays(7) : null,
                'description' => fake()->paragraph(2),
                'status' => $status,
                'verification_note' => $status === 'revision' ? 'Sertifikat belum terbaca jelas, mohon unggah ulang.' : null,
            ]);

            $achievement->placements()->attach($placements->random()->id);
            $achievement->lecturers()->attach($lecturers->random()->id, ['advisor_order' => 1]);

            foreach ($team->values() as $position => $student) {
                $isLeader = $position === 0;

                $achievement->students()->attach($student->id, [
                    'role' => $isLeader ? 'Ketua' : 'Anggota',
                    'experience' => $isLeader ? fake()->paragraph(3) : null,
                    'reflection' => $isLeader ? fake()->sentence(15) : null,
                ]);
            }

            $achievement->members()->first()->skills()->attach($skills->random(2)->pluck('id'));
        }
    }
}
