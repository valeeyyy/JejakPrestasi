<?php

namespace Database\Seeders;

use App\Models\Lecturer;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class LecturerSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Informatika', null, 'Andi Pratama', 'S.Kom., M.Kom.'],
            ['Informatika', 'Dr.', 'Budi Santoso', 'S.T., M.T.'],
            ['Sistem Informasi Bisnis', null, 'Rina Wijaya', 'S.Kom., M.M.'],
            ['Visual Communication Design', null, 'Andreas Kurniawan', 'S.Sn., M.Ds.'],
            ['International Business Management', 'Prof. Dr.', 'Lina Hartono', 'M.B.A.'],
            ['Digital Media Communication', null, 'Sarah Gunawan', 'S.I.Kom., M.Si.'],
        ];

        foreach ($data as [$program, $front, $name, $back]) {
            Lecturer::create([
                'study_program_id' => StudyProgram::where('name', $program)->value('id'),
                'front_title' => $front,
                'name' => $name,
                'back_title' => $back,
            ]);
        }
    }
}
