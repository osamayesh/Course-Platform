<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PlanAccessMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user has selected a plan
        $hasChosenPlan = session('has_chosen_plan', false);
        $selectedPlanTier = session('selected_plan_tier', null);
        
        if (!$hasChosenPlan || !$selectedPlanTier) {
            return redirect()->route('pricing')
                ->with('error', 'Please select a plan to access course content.');
        }
        
        // If we're trying to access a course content, check plan access
        if ($request->route('courseContent')) {
            $courseContent = $request->route('courseContent');
            $course = $courseContent->course;
            
            // Check if the course is accessible by the selected plan
            if (!$course->isAccessibleByPlan($selectedPlanTier)) {
                return redirect()->route('courses')
                    ->with('error', 'Your current plan does not include access to this course. Please upgrade your plan.');
            }
        }
        
        return $next($request);
    }
}
