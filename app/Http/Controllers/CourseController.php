<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseContent;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $tab = $request->get('tab', 'opened');
        $sort = $request->get('sort', 'popular');
        
        // Check if user has selected a plan
        $selectedPlan = session('selected_plan_tier');
        
        $query = Course::with('courseContents');
        
        // Filter by plan tier if user has selected one
        if ($selectedPlan) {
            $query = Course::getCoursesForPlan($selectedPlan)->with('courseContents');
        }
        
        // Filter by category tab
        if ($tab !== 'all') {
            $query->where('category', $tab);
        }
        
        // Apply search filter
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }
        
        // Apply sorting
        switch ($sort) {
            case 'newest':
                $query->latest('created_at');
                break;
            default: // popular
                $query->latest('created_at');
                break;
        }
        
        $courses = $query->paginate(8)->withQueryString();
        
        // Define tabs and other data
        $tabs = [
            'all' => 'All',
            'opened' => 'Opened',
            'coming soon' => 'Coming Soon',
            'archived' => 'Archived'
        ];
        
        $sortOptions = [
            'popular' => 'Popular Class',
            'newest' => 'Newest'
        ];
        
        // Pass selected plan info to view
        $planInfo = [
            'selected_plan' => $selectedPlan,
            'plan_name' => $this->getPlanName($selectedPlan)
        ];
        
        return view('courses', compact('courses', 'tabs', 'sortOptions', 'search', 'tab', 'sort', 'planInfo'));
    }
    
    public function show(Course $course)
    {
        $course->load('courseContents');
        return view('course-details', compact('course'));
    }
    
    public function showContent(CourseContent $courseContent)
    {
        $courseContent->load('course');
        return view('course-content', compact('courseContent'));
    }

    public function showContent2(CourseContent $courseContent)
    {
        $courseContent->load('course');
        return view('course_content2', compact('courseContent'));
    }

    public function selectPlan(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'country_code' => 'required|string|max:10',
            'phone' => 'required|string|max:20',
            'plan_type' => 'nullable|string|max:100',
            'plan_tier' => 'required|string|in:college,standard,premium', // Add plan tier validation
        ]);

        // Map plan type to tier for backward compatibility
        $planTier = $validated['plan_tier'];
        
        // Store plan selection data in the session
        session([
            'has_chosen_plan' => true,
            'selected_plan_tier' => $planTier,
            'plan_data' => [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'country_code' => $validated['country_code'],
                'phone' => $validated['phone'],
                'plan_type' => $validated['plan_type'] ?? $this->getPlanName($planTier),
                'plan_tier' => $planTier,
                'selected_at' => now()->toDateTimeString()
            ]
        ]);

        // You can also store this in database if needed
        // For now, we're using session storage

        return response()->json([
            'success' => true,
            'message' => 'Plan selected successfully! You can now access course content.',
            'redirect_url' => route('courses')
        ]);
    }

    /**
     * Get human-readable plan name from tier
     */
    private function getPlanName($planTier)
    {
        $planNames = [
            'college' => 'College Program (₹20,000)',
            'standard' => 'Employee Program (₹50,000)',
            'premium' => 'Complete Transformation Program (₹75,000)',
        ];

        return $planNames[$planTier] ?? 'Unknown Plan';
    }
}
