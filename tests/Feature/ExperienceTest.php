<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Skill;
use App\Models\Student;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExperienceTest extends TestCase
{
    use RefreshDatabase;

    private Achievement $achievement;

    private Student $lead;

    private Student $mate;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        [$this->lead, $this->mate] = Student::take(2)->get()->all();
        $this->achievement = Achievement::first();
        $this->achievement->students()->sync([$this->lead->id => ['role' => 'Ketua'], $this->mate->id => ['role' => 'Anggota']]);
    }

    public function test_member_saves_own_story_without_changing_teammate(): void
    {
        $skill = Skill::first();

        $this->actingAs($this->lead->user)->put(route('student.experience.update', $this->achievement), [
            'role' => 'Backend developer',
            'experience' => 'Saya membangun API dan database untuk aplikasi kami selama tiga hari lomba.',
            'reflection' => 'Belajar membagi tugas.',
            'skills' => [$skill->id],
            'new_skills' => 'Laravel Sanctum',
        ])->assertRedirect();

        $leadRow = $this->achievement->members()->where('student_id', $this->lead->id)->first();
        $mateRow = $this->achievement->members()->where('student_id', $this->mate->id)->first();

        $this->assertSame('Backend developer', $leadRow->role);
        $this->assertCount(2, $leadRow->skills);
        $this->assertNull($mateRow->experience);
        $this->assertCount(0, $mateRow->skills);
    }

    public function test_non_member_is_blocked(): void
    {
        $outsider = Student::whereNotIn('id', [$this->lead->id, $this->mate->id])->first();

        $this->actingAs($outsider->user)->get(route('student.experience.edit', $this->achievement))->assertForbidden();
    }
}
