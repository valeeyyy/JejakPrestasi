<?php

namespace Tests\Feature;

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
}
