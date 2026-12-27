<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VerificationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('role', 'admin')->first();
    }

    public function test_admin_sees_pending_queue(): void
    {
        $pending = Achievement::pending()->with('competition')->first();

        $this->actingAs($this->admin)->get(route('admin.verifications.index'))
            ->assertOk()
            ->assertSee($pending->competition->name);
    }

    public function test_only_admin_can_open_the_review_pages(): void
    {
        $achievement = Achievement::pending()->first();
        $student = Student::first();

        $this->actingAs($this->admin)->get(route('admin.verifications.show', $achievement))->assertOk();
        $this->actingAs($student->user)->get(route('admin.verifications.index'))->assertForbidden();
        $this->actingAs($student->user)->get(route('admin.verifications.show', $achievement))->assertForbidden();
    }

    public function test_admin_can_search_by_team_member_name(): void
    {
        $student = Student::where('slug', 'marsha-valerie')->first();

        $this->actingAs($this->admin)
            ->get(route('admin.verifications.index', ['status' => 'all', 'search' => $student->user->name]))
            ->assertViewHas('achievements', fn ($achievements) => $achievements->total() === 4);
    }
}
