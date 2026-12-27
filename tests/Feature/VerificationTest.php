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

    public function test_approve_records_verifier_and_time(): void
    {
        $achievement = Achievement::pending()->first();

        $this->actingAs($this->admin)
            ->patch(route('admin.verifications.update', $achievement), ['decision' => 'approved'])
            ->assertRedirect(route('admin.verifications.index'));

        $achievement->refresh();
        $this->assertSame('approved', $achievement->status);
        $this->assertSame($this->admin->id, $achievement->verified_by);
        $this->assertNotNull($achievement->verified_at);
    }

    public function test_revision_requires_a_note(): void
    {
        $achievement = Achievement::pending()->first();

        $this->actingAs($this->admin)
            ->patch(route('admin.verifications.update', $achievement), ['decision' => 'revision'])
            ->assertSessionHasErrors('verification_note');

        $this->assertSame('pending', $achievement->fresh()->status);
    }

    public function test_already_decided_achievement_cannot_be_verified_again(): void
    {
        $achievement = Achievement::approved()->first();

        $this->actingAs($this->admin)
            ->patch(route('admin.verifications.update', $achievement), ['decision' => 'rejected', 'verification_note' => 'x'])
            ->assertForbidden();
    }

    public function test_student_cannot_verify(): void
    {
        $student = Student::first();

        $this->actingAs($student->user)
            ->patch(route('admin.verifications.update', Achievement::pending()->first()), ['decision' => 'approved'])
            ->assertForbidden();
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
