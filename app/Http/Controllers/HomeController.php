<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Course;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        // Get courses for the home page - limit to show popular/featured courses
        $courses = Course::where('category', '!=', 'archived')->take(8)->get();
        
        return view('home', compact('courses'));
    }

    public function contact()
    {
        return view('Contact');
    }

    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'issue_type' => 'required|string|in:course_structure,payment_failure,technical_support,general_inquiry,other',
            'message' => 'required|string|min:10',
        ]);

        // Store the contact message with correct field names
        ContactMessage::create([
            'name' => $validated['name'],
            'contact_email' => $validated['email'],
            'phone_number' => $validated['phone'],
            'issue_related_to' => $validated['issue_type'],
            'message' => $validated['message'],
            'status' => 'new'
        ]);

        return redirect()->route('contact')->with('success', 'Thank you! Your message has been sent successfully. We will get back to you soon.');
    }
}
