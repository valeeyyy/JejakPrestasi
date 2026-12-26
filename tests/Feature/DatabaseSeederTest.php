<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Competition;
use App\Models\CompetitionCategory;
use App\Models\Lecturer;
use App\Models\Level;
use App\Models\Placement;
use App\Models\Student;
use App\Models\StudyProgram;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_account_is_seeded_with_the_admin_role(): void
    {
        $admin = User::where('email', 'admin@jejakprestasi.test')->first();

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isStudent());
    }

    public function test_deleted_user_is_kept_in_the_database(): void
    {
        $user = User::factory()->create();

        $user->delete();

        $this->assertTrue($user->fresh()->isStudent());
        $this->assertSoftDeleted($user);
    }

    public function test_study_program_belongs_to_a_faculty(): void
    {
        $studyProgram = StudyProgram::where('name', 'Informatika')->first();

        $this->assertSame('School of Information Technology', $studyProgram->faculty->name);
        $this->assertTrue($studyProgram->faculty->studyPrograms->contains($studyProgram));
    }

    public function test_lecturer_full_name_includes_the_titles(): void
    {
        $withBothTitles = Lecturer::where('name', 'Budi Santoso')->first();
        $withBackTitle = Lecturer::where('name', 'Andi Pratama')->first();

        $this->assertSame('Dr. Budi Santoso, S.T., M.T.', $withBothTitles->full_name);
        $this->assertSame('Andi Pratama, S.Kom., M.Kom.', $withBackTitle->full_name);
        $this->assertSame('Informatika', $withBothTitles->studyProgram->name);
    }

    public function test_competition_options_are_seeded_in_order(): void
    {
        $this->assertSame(
            ['Regional', 'Nasional', 'Internasional'],
            Level::orderBy('sort_order')->pluck('name')->all()
        );
        $this->assertSame(2, CompetitionCategory::count());
        $this->assertTrue(Placement::where('rank_order', 1)->first()->is_winner);
        $this->assertFalse(Placement::where('name', 'Finalis')->first()->is_winner);
    }

    public function test_student_profile_is_linked_to_its_account(): void
    {
        $student = Student::where('slug', 'marsha-valerie')->first();

        $this->assertTrue($student->user->isStudent());
        $this->assertTrue($student->user->student->is($student));
        $this->assertSame('Informatika', $student->studyProgram->name);
    }

    public function test_competition_belongs_to_a_level_and_a_category(): void
    {
        $competition = Competition::factory()->create();

        $this->assertTrue($competition->level->competitions->contains($competition));
        $this->assertTrue($competition->category->competitions->contains($competition));
    }

    public function test_demo_student_has_an_achievement_in_every_status(): void
    {
        $student = Student::where('slug', 'marsha-valerie')->first();

        $this->assertEqualsCanonicalizing(
            Achievement::STATUSES,
            $student->achievements->pluck('status')->all()
        );
    }

    public function test_seeded_achievement_has_its_related_data(): void
    {
        $achievement = Achievement::first();

        $this->assertSame('Ketua', $achievement->students->first()->pivot->role);
        $this->assertCount(1, $achievement->placements);
        $this->assertCount(1, $achievement->lecturers);
        $this->assertCount(2, $achievement->members->first()->skills);
        $this->assertNotNull($achievement->competition);
    }
}
