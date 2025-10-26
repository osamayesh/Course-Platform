<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call the UsersTableSeeder to create users with different roles
        $this->call([
            UsersTableSeeder::class,
            SampleCoursesSeeder::class,
            PlanTierCoursesSeeder::class,
        ]);
        
        // Seeders have been added
    }
}
