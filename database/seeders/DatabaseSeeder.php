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
        // Create default Admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@anatomyx.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create default Student user
        User::create([
            'name' => 'Student User',
            'email' => 'student@anatomyx.com',
            'password' => bcrypt('student123'),
            'role' => 'student',
            'email_verified_at' => now(),
        ]);

        $this->call([
            AnatomySeeder::class,
            QuizSeeder::class,
        ]);
    }
}
