<?php

namespace Database\Seeders;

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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'admin123',
            'role' => 'admin'
        ]);
        
        User::create([
            'name' => 'udin',
            'email' => 'udin@example.com',
            'password' => 'udin123',
            'role' => 'user'
        ]);

        User::create([
            'name' => 'budi',
            'email' => 'budi@example.com',
            'password' => 'budi123',
            'role' => 'user'
        ]);

        $this->call([
            TicketSeeder::class,
        ]);
    }
}
