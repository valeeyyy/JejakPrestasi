<?php

namespace Database\Seeders;

use App\Models\Faculty;
use Illuminate\Database\Seeder;

class FacultySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['SIF', 'School of Information Technology', ['Informatika', 'Sistem Informasi Bisnis']],
            ['SCI', 'School of Creative Industry', ['Visual Communication Design', 'Interior Architecture']],
            ['SBM', 'School of Business and Management', ['International Business Management', 'Business Management']],
            ['SOC', 'School of Communication', ['Digital Media Communication']],
        ];

        foreach ($data as [$code, $name, $programs]) {
            $faculty = Faculty::create(['code' => $code, 'name' => $name]);
            foreach ($programs as $program) {
                $faculty->studyPrograms()->create(['name' => $program, 'degree' => 'S1']);
            }
        }
    }
}
