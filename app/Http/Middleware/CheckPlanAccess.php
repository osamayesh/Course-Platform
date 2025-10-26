<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPlanAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'You must be logged in to access course content.');
        }

        // Check if user has chosen a plan
        if (!session('has_chosen_plan')) {
            return redirect()->route('pricing')->with('error', 'You must choose a plan before accessing course content.');
        }

        return $next($request);
    }
} 