<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_running_database_seeder_again_preserves_the_existing_seed_user(): void
    {
        $this->seed();

        User::query()
            ->where('email', 'test@example.com')
            ->update(['name' => 'Updated Test User']);

        $this->seed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'name' => 'Updated Test User',
        ]);
    }
}
