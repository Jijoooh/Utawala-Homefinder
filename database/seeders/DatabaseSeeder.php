<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@utawala.com',
            'phone' => '254712345678',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        // Create agent users
        User::factory(5)->create([
            'role' => 'agent',
        ]);

        // Create customer users
        User::factory(20)->create([
            'role' => 'customer',
        ]);

        // Create sample properties
        $this->call(PropertySeeder::class);
    }
}
