<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanTierCoursesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Assign plan tiers to courses
        $this->assignPlanTiersToCourses();
    }
    
    /**
     * Assign plan tiers to courses
     */
    private function assignPlanTiersToCourses(): void
    {
        // Get all courses
        $courses = \App\Models\Course::all();
        
        // Count the total number of courses
        $totalCourses = $courses->count();
        
        if ($totalCourses === 0) {
            $this->command->info('No courses found. Please run the course seeder first.');
            return;
        }
        
        // Divide courses into tiers (40% college, 30% standard, 30% premium)
        $collegeCount = (int) ceil($totalCourses * 0.4);
        $standardCount = (int) ceil(($totalCourses - $collegeCount) * 0.5);
        $premiumCount = $totalCourses - $collegeCount - $standardCount;
        
        // Assign college tier (accessible by all tiers)
        $courses->take($collegeCount)->each(function ($course) {
            $course->plan_tiers = ['college', 'standard', 'premium'];
            $course->save();
            $this->command->info("Course '{$course->title}' assigned to College, Standard and Premium tiers");
        });
        
        // Assign standard tier (accessible by standard and premium tiers)
        $courses->skip($collegeCount)->take($standardCount)->each(function ($course) {
            $course->plan_tiers = ['standard', 'premium'];
            $course->save();
            $this->command->info("Course '{$course->title}' assigned to Standard and Premium tiers");
        });
        
        // Assign premium tier (accessible by premium tier only)
        $courses->skip($collegeCount + $standardCount)->take($premiumCount)->each(function ($course) {
            $course->plan_tiers = ['premium'];
            $course->save();
            $this->command->info("Course '{$course->title}' assigned to Premium tier only");
        });
    }
}
