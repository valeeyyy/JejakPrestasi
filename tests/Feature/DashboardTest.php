<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Competition;
use App\Models\Placement;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        Achievement::query()->delete();
        $this->admin = User::where('role', User::ROLE_ADMIN)->first();

        $this->createAchievement('2025-05-10', 'Juara 1');
        $this->createAchievement('2025-08-10', 'Finalis');
        $this->createAchievement('2026-03-10', 'Juara 2');
        $this->createAchievement('2026-04-10', 'Juara 1', 'pending');
    }

    private function createAchievement(string $date, string $placement, string $status = 'approved'): Achievement
    {
        $student = Student::first();
        $achievement = Competition::factory()
            ->create(['start_date' => $date, 'end_date' => $date])
            ->achievements()
            ->create(['created_by' => $student->user_id, 'description' => 'Contoh prestasi.', 'status' => $status]);

        $achievement->placements()->attach(Placement::where('name', $placement)->first());
        $achievement->students()->attach($student, ['role' => 'Ketua']);

        return $achievement;
    }

    public function test_summary_counts_only_approved_achievements(): void
    {
        $this->actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHasAll(['total' => 3, 'winners' => 2, 'firstPlacePercentage' => 33.3]);
    }

    public function test_year_filter_updates_the_summary(): void
    {
        $this->actingAs($this->admin)->get(route('admin.dashboard', ['year' => 2025]))
            ->assertViewHasAll(['selectedYear' => 2025, 'total' => 2, 'winners' => 1, 'firstPlacePercentage' => 50.0]);

        $this->actingAs($this->admin)->get(route('admin.dashboard', ['year' => 'invalid']))
            ->assertViewHasAll(['selectedYear' => null, 'total' => 3]);
    }

    public function test_dashboard_opens_without_any_achievement(): void
    {
        Achievement::query()->delete();

        $this->actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHasAll(['total' => 0, 'firstPlacePercentage' => 0]);
    }

    public function test_student_cannot_open_the_dashboard(): void
    {
        $this->actingAs(Student::first()->user)->get(route('admin.dashboard'))->assertForbidden();
    }
}
