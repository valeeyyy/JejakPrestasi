<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MyAchievementsTest extends TestCase
{
    use RefreshDatabase;

    private Student $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->student = Student::where('slug', 'marsha-valerie')->first();
    }

    public function test_student_only_sees_own_achievements_and_can_filter_by_status(): void
    {
        $this->actingAs($this->student->user)
            ->get(route('student.achievements.index'))
            ->assertOk()
            ->assertViewHas('achievements', fn ($achievements) => $achievements->total() === 4);

        $this->actingAs($this->student->user)
            ->get(route('student.achievements.index', ['status' => 'revision']))
            ->assertViewHas('achievements', fn ($achievements) => $achievements->total() === 1)
            ->assertSee('Sertifikat belum terbaca jelas');
    }

    public function test_only_team_members_can_open_the_detail_page(): void
    {
        $achievement = $this->student->achievements->first();
        $outsider = Student::whereNotIn('id', $achievement->students->pluck('id'))->first();

        $this->actingAs($this->student->user)->get(route('student.achievements.show', $achievement))->assertOk();
        $this->actingAs($outsider->user)->get(route('student.achievements.show', $achievement))->assertForbidden();
    }

    public function test_admin_cannot_open_the_student_list(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();

        $this->actingAs($admin)->get(route('student.achievements.index'))->assertForbidden();
    }
}
