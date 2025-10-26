<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', [App\Http\Controllers\HomeController::class, 'home'])->name('home');

Route::get('/courses', [App\Http\Controllers\CourseController::class, 'index'])->name('courses');
Route::get('/courses/{course}', [App\Http\Controllers\CourseController::class, 'show'])->name('courses.show');
// Protected course content route - requires login and plan selection
Route::get('/course-content/{courseContent}', [App\Http\Controllers\CourseController::class, 'showContent'])
    ->name('course-content.show')
    ->middleware('plan.tier.access');

// Alternative course content layout
Route::get('/course-content2/{courseContent}', [App\Http\Controllers\CourseController::class, 'showContent2'])
    ->name('course-content2.show')
    ->middleware('plan.tier.access');

Route::get('/faq', function () {
    return view('faq');
})->name('faq');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/createaccount', function () {
    return view('createaccount');
})->name('register');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/register', function () {
    return redirect('/createaccount');
});

Route::get('/course-selector', function () {
    return view('course-selector');
})->name('course-selector');

Route::get('/contact', [App\Http\Controllers\HomeController::class, 'contact'])->name('contact');

Route::get('/test-contact', function () {
    return view('test-contact');
})->name('test-contact');

Route::post('/test-contact', function () {
    // Handle test contact form submission
    return redirect('/test-contact')->with('success', 'Thank you! Your test message has been sent.');
})->name('test-contact.submit');

Route::get('/pricing', function () {
    return view('Pricing');
})->name('pricing');

Route::post('/contact', [App\Http\Controllers\HomeController::class, 'contactSubmit'])->name('contact.submit');

// Plan selection route
Route::post('/select-plan', [App\Http\Controllers\CourseController::class, 'selectPlan'])->name('select-plan');

Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Temporary debug route to check database content
Route::get('/debug-courses', function () {
    $courses = \App\Models\Course::with('courseContents')->get();
    $courseCount = $courses->count();
    $contentCount = \App\Models\CourseContent::count();
    
    return response()->json([
        'courses_count' => $courseCount,
        'content_count' => $contentCount,
        'courses' => $courses->map(function($course) {
            return [
                'id' => $course->id,
                'title' => $course->title,
                'content_count' => $course->courseContents->count(),
                'first_content_id' => $course->courseContents->first()->id ?? null
            ];
        })
    ]);
})->name('debug.courses');

// Temporary test route for course content (without middleware)
Route::get('/test-course-content/{courseContent}', [App\Http\Controllers\CourseController::class, 'showContent'])->name('test-course-content.show');

// Temporary route to set plan session for testing
Route::get('/set-test-plan', function () {
    session([
        'has_chosen_plan' => true,
        'plan_data' => [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'country_code' => '+1',
            'phone' => '1234567890',
            'plan_type' => 'Test Plan',
            'selected_at' => now()->toDateTimeString()
        ]
    ]);
    
    return response()->json([
        'success' => true,
        'message' => 'Test plan has been set in session. You can now access course content.',
        'session_data' => session('plan_data')
    ]);
})->name('set-test-plan');

// Protected admin routes
Route::middleware(['auth', 'admin'])->group(function () {
    // Admin Routes with admin middleware
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
        
        // Course Management
        Route::get('/courses', [App\Http\Controllers\AdminController::class, 'courseIndex'])->name('courses.index');
        Route::get('/courses/create', [App\Http\Controllers\AdminController::class, 'courseCreate'])->name('courses.create');
        Route::post('/courses', [App\Http\Controllers\AdminController::class, 'courseStore'])->name('courses.store');
        Route::get('/courses/{course}', [App\Http\Controllers\AdminController::class, 'courseShow'])->name('courses.show');
        Route::get('/courses/{course}/edit', [App\Http\Controllers\AdminController::class, 'courseEdit'])->name('courses.edit');
        Route::put('/courses/{course}', [App\Http\Controllers\AdminController::class, 'courseUpdate'])->name('courses.update');
        Route::delete('/courses/{course}', [App\Http\Controllers\AdminController::class, 'courseDestroy'])->name('courses.destroy');
        
        // Course Content Management
        Route::get('/courses/{course}/content', [App\Http\Controllers\AdminController::class, 'contentIndex'])->name('content.index');
        Route::get('/courses/{course}/content/create', [App\Http\Controllers\AdminController::class, 'contentCreate'])->name('content.create');
        Route::post('/courses/{course}/content', [App\Http\Controllers\AdminController::class, 'contentStore'])->name('content.store');
        Route::get('/courses/{course}/content/{content}', [App\Http\Controllers\AdminController::class, 'contentShow'])->name('content.show');
        Route::get('/courses/{course}/content/{content}/edit', [App\Http\Controllers\AdminController::class, 'contentEdit'])->name('content.edit');
        Route::put('/courses/{course}/content/{content}', [App\Http\Controllers\AdminController::class, 'contentUpdate'])->name('content.update');
        Route::delete('/courses/{course}/content/{content}', [App\Http\Controllers\AdminController::class, 'contentDestroy'])->name('content.destroy');
        
        // Contact Messages Management
        Route::get('/messages', [App\Http\Controllers\AdminController::class, 'messagesIndex'])->name('messages.index');
        Route::get('/messages/{message}', [App\Http\Controllers\AdminController::class, 'messagesShow'])->name('messages.show');
        Route::patch('/messages/{message}/read', [App\Http\Controllers\AdminController::class, 'messagesMarkAsRead'])->name('messages.mark-read');
        Route::patch('/messages/{message}/responded', [App\Http\Controllers\AdminController::class, 'messagesMarkAsResponded'])->name('messages.mark-responded');
        Route::delete('/messages/{message}', [App\Http\Controllers\AdminController::class, 'messagesDestroy'])->name('messages.destroy');
    });
});
