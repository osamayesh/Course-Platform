<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckPlanDistribution extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'plan:check-distribution';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check how many courses are available for each plan tier';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Plan Distribution Report:');
        $this->info('========================');
        
        // Get courses for each tier
        $collegeCourses = \App\Models\Course::whereJsonContains('plan_tiers', 'college')->get();
        $standardCourses = \App\Models\Course::whereJsonContains('plan_tiers', 'standard')->get();
        $premiumCourses = \App\Models\Course::whereJsonContains('plan_tiers', 'premium')->get();
        
        $this->info("College Program (₹20,000): {$collegeCourses->count()} courses");
        $this->info("Employee Program (₹50,000): {$standardCourses->count()} courses");
        $this->info("Complete Transformation Program (₹75,000): {$premiumCourses->count()} courses");
        
        $this->info("\nDetailed Course List:");
        $this->info("====================");
        
        $this->info("\nCollege Program courses:");
        foreach ($collegeCourses as $course) {
            $this->line("- {$course->title}");
        }
        
        $this->info("\nEmployee Program courses:");
        foreach ($standardCourses as $course) {
            $this->line("- {$course->title}");
        }
        
        $this->info("\nComplete Transformation Program courses:");
        foreach ($premiumCourses as $course) {
            $this->line("- {$course->title}");
        }
        
        return 0;
    }
}
