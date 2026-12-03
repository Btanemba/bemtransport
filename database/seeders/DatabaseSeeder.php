<?php

namespace Database\Seeders;

use App\Models\BemRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        BemRole::firstOrCreate(
            ['code' => 'PSG'],
            ['name' => 'Passenger', 'description' => 'Default role for self-registered users'],
        );

        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
