<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseContent;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalCourses = Course::count();
        $openedCourses = Course::where('category', 'opened')->count();
        $comingSoonCourses = Course::where('category', 'coming soon')->count();
        $archivedCourses = Course::where('category', 'archived')->count();
        $totalContent = CourseContent::count();
        
        // Contact messages statistics
        $totalMessages = ContactMessage::count();
        $newMessages = ContactMessage::where('status', 'new')->count();
        $readMessages = ContactMessage::where('status', 'read')->count();
        $respondedMessages = ContactMessage::where('status', 'responded')->count();
        
        // Get recent courses for dashboard
        $recentCourses = Course::with('courseContents')->latest()->take(5)->get();
        
        // Get recent course content
        $recentContent = CourseContent::with('course')->latest()->take(5)->get();
        
        // Get recent contact messages
        $recentMessages = ContactMessage::latest()->take(5)->get();
        
        return view('admin.dashboard', compact(
            'totalCourses', 
            'openedCourses', 
            'comingSoonCourses', 
            'archivedCourses', 
            'totalContent',
            'totalMessages',
            'newMessages',
            'readMessages',
            'respondedMessages',
            'recentCourses',
            'recentContent',
            'recentMessages'
        ));
    }

    // Course Management
    public function courseIndex()
    {
        $courses = Course::with('courseContents')->latest()->paginate(10);
        return view('admin.courses.index', compact('courses'));
    }

    public function courseCreate()
    {
        return view('admin.courses.create');
    }

    public function courseStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image_path' => 'nullable|string',
            'category' => 'required|in:opened,coming soon,archived',
        ]);

        Course::create($validated);

        return redirect()->route('admin.courses.index')->with('success', 'Course created successfully!');
    }

    public function courseShow(Course $course)
    {
        $course->load('courseContents');
        return view('admin.courses.show', compact('course'));
    }

    public function courseEdit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    public function courseUpdate(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image_path' => 'nullable|string',
            'category' => 'required|in:opened,coming soon,archived',
        ]);

        $course->update($validated);

        return redirect()->route('admin.courses.index')->with('success', 'Course updated successfully!');
    }

    public function courseDestroy(Course $course)
    {
        $course->delete();
        return redirect()->route('admin.courses.index')->with('success', 'Course deleted successfully!');
    }

    // Course Content Management
    public function contentIndex(Course $course)
    {
        $contents = $course->courseContents()->paginate(10);
        return view('admin.content.index', compact('course', 'contents'));
    }

    public function contentCreate(Course $course)
    {
        return view('admin.content.create', compact('course'));
    }

    public function contentStore(Request $request, Course $course)
    {
        $validated = $request->validate([
            'about_the_course' => 'nullable|string',
            'course_logo' => 'nullable|url',
            'objectives' => 'required|string',
            'course_content' => 'nullable|string',
            'projects' => 'nullable|string',
            'tools' => 'nullable|json',
            'platforms' => 'nullable|json',
        ]);

        $validated['course_id'] = $course->id;

        // Parse JSON fields
        if ($validated['tools']) {
            $validated['tools'] = json_decode($validated['tools'], true);
        }
        if ($validated['platforms']) {
            $validated['platforms'] = json_decode($validated['platforms'], true);
        }

        CourseContent::create($validated);

        return redirect()->route('admin.content.index', $course)->with('success', 'Content created successfully!');
    }

    public function contentShow(Course $course, CourseContent $content)
    {
        return view('admin.content.show', compact('course', 'content'));
    }

    public function contentEdit(Course $course, CourseContent $content)
    {
        return view('admin.content.edit', compact('course', 'content'));
    }

    public function contentUpdate(Request $request, Course $course, CourseContent $content)
    {
        $validated = $request->validate([
            'about_the_course' => 'nullable|string',
            'course_logo' => 'nullable|url',
            'objectives' => 'required|string',
            'course_content' => 'nullable|string',
            'projects' => 'nullable|string',
            'tools' => 'nullable|json',
            'platforms' => 'nullable|json',
        ]);

        // Parse JSON fields
        if ($validated['tools']) {
            $validated['tools'] = json_decode($validated['tools'], true);
        }
        if ($validated['platforms']) {
            $validated['platforms'] = json_decode($validated['platforms'], true);
        }

        $content->update($validated);

        return redirect()->route('admin.content.index', $course)->with('success', 'Content updated successfully!');
    }

    public function contentDestroy(Course $course, CourseContent $content)
    {
        $content->delete();
        return redirect()->route('admin.content.index', $course)->with('success', 'Content deleted successfully!');
    }

    // Contact Message Management
    public function messagesIndex()
    {
        $messages = ContactMessage::latest()->paginate(15);
        return view('admin.messages.index', compact('messages'));
    }

    public function messagesShow(ContactMessage $message)
    {
        // Mark as read when viewed
        if ($message->status === 'new') {
            $message->markAsRead();
        }
        
        return view('admin.messages.show', compact('message'));
    }

    public function messagesMarkAsRead(ContactMessage $message)
    {
        $message->markAsRead();
        return back()->with('success', 'Message marked as read');
    }

    public function messagesMarkAsResponded(ContactMessage $message)
    {
        $message->markAsResponded();
        return back()->with('success', 'Message marked as responded');
    }

    public function messagesDestroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Message deleted successfully!');
    }
} 