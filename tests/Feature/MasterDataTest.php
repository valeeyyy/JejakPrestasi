<?php

namespace Tests\Feature;

use App\Models\Faculty;
use App\Models\Lecturer;
use App\Models\StudyProgram;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('role', 'admin')->first();
    }

    public function test_admin_can_search_and_create_a_faculty(): void
    {
        $this->actingAs($this->admin)->get(route('admin.faculties.index', ['search' => 'Informat']))->assertOk();

        $this->actingAs($this->admin)
            ->post(route('admin.faculties.store'), ['code' => 'SMD', 'name' => 'School of Medicine'])
            ->assertRedirect(route('admin.faculties.index'));

        $this->assertDatabaseHas('faculties', ['code' => 'SMD']);
    }

    public function test_duplicate_name_is_rejected(): void
    {
        $existing = Faculty::first();

        $this->actingAs($this->admin)
            ->post(route('admin.faculties.store'), ['code' => 'NEW', 'name' => $existing->name])
            ->assertSessionHasErrors('name');
    }

    public function test_faculty_in_use_cannot_be_deleted(): void
    {
        $faculty = Faculty::has('studyPrograms')->first();

        $this->actingAs($this->admin)->delete(route('admin.faculties.destroy', $faculty))->assertSessionHas('error');
        $this->assertModelExists($faculty);
    }

    public function test_every_master_page_opens(): void
    {
        foreach (['faculties', 'study-programs', 'levels', 'categories', 'placements', 'lecturers'] as $page) {
            $this->actingAs($this->admin)->get(route("admin.{$page}.index"))->assertOk();
            $this->actingAs($this->admin)->get(route("admin.{$page}.create"))->assertOk();
        }
    }

    public function test_admin_can_update_and_delete_an_unused_lecturer(): void
    {
        $lecturer = Lecturer::create([
            'study_program_id' => StudyProgram::first()->id,
            'name' => 'Dewi Lestari',
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.lecturers.update', $lecturer), [
                'study_program_id' => $lecturer->study_program_id,
                'front_title' => 'Dr.',
                'name' => 'Dewi Lestari',
                'back_title' => 'M.Kom.',
            ])
            ->assertRedirect(route('admin.lecturers.index'));
        $this->assertSame('Dr. Dewi Lestari, M.Kom.', $lecturer->fresh()->full_name);

        $this->actingAs($this->admin)->delete(route('admin.lecturers.destroy', $lecturer))->assertRedirect();
        $this->assertModelMissing($lecturer);
    }
}
