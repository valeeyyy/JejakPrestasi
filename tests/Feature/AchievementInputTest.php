<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Lecturer;
use App\Models\Level;
use App\Models\Placement;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AchievementInputTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'competition_name' => 'Gemastik 2026',
            'organizer' => 'Puspresnas',
            'level_id' => Level::first()->id,
            'category_id' => 1,
            'start_date' => '2026-10-01',
            'end_date' => '2026-10-03',
            'description' => 'Lomba pengembangan perangkat lunak tingkat nasional.',
            'placements' => [Placement::first()->id, Placement::where('name', 'Best Paper')->value('id')],
            'lecturer_1' => Lecturer::first()->id,
            'lecturer_2' => Lecturer::skip(1)->first()->id,
            'certificate' => UploadedFile::fake()->create('sertifikat.pdf', 500, 'application/pdf'),
        ], $overrides);
    }

    public function test_team_achievement_is_linked_to_every_member_in_one_input(): void
    {
        $lead = Student::where('slug', 'marsha-valerie')->first();
        $mates = Student::whereKeyNot($lead->id)->take(2)->pluck('id')->all();

        $this->actingAs($lead->user)
            ->post(route('student.achievements.store'), $this->payload(['members' => $mates]))
            ->assertRedirect();

        $achievement = Achievement::latest('id')->first();
        $this->assertSame('pending', $achievement->status);
        $this->assertSame($lead->user_id, $achievement->created_by);
        $this->assertCount(3, $achievement->students);
        $this->assertCount(2, $achievement->placements);
        $this->assertCount(2, $achievement->lecturers);
        Storage::disk('public')->assertExists($achievement->documents->first()->file_path);

        $mate = Student::find($mates[0]);
        $this->actingAs($mate->user)->get(route('student.achievements.index'))->assertSee('Gemastik 2026');
    }

    public function test_invalid_file_and_missing_fields_are_rejected(): void
    {
        $student = Student::where('slug', 'marsha-valerie')->first();

        $this->actingAs($student->user)
            ->post(route('student.achievements.store'), $this->payload([
                'competition_name' => '',
                'placements' => [],
                'certificate' => UploadedFile::fake()->create('virus.exe', 3000),
            ]))
            ->assertSessionHasErrors(['competition_name', 'placements', 'certificate']);
    }

    public function test_admin_cannot_open_student_pages(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin)->get(route('student.achievements.index'))->assertForbidden();
    }

    public function test_second_advisor_is_optional_but_needs_the_first(): void
    {
        $student = Student::where('slug', 'marsha-valerie')->first();

        $this->actingAs($student->user)
            ->post(route('student.achievements.store'), $this->payload(['lecturer_2' => null]))
            ->assertSessionHasNoErrors();

        $this->actingAs($student->user)
            ->post(route('student.achievements.store'), $this->payload(['lecturer_1' => null]))
            ->assertSessionHasErrors('lecturer_1');
    }
}
