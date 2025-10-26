@extends('admin.layout')

@section('title', 'Admin Dashboard - EZY Skills')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-600">Welcome, {{ auth()->user()->name }}!</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Course Statistics -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-2xl font-bold text-blue-700">{{ $totalCourses }}</div>
        <div class="text-gray-600">Total Courses</div>
        <div class="text-xs text-gray-500 mt-2">
            {{ $openedCourses }} opened • {{ $comingSoonCourses }} coming soon • {{ $archivedCourses }} archived
        </div>
    </div>
    
    <!-- Course Content Statistics -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-2xl font-bold text-purple-600">{{ $totalContent }}</div>
        <div class="text-gray-600">Course Contents</div>
    </div>
    
    <!-- Contact Messages Statistics -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-2xl font-bold text-orange-600">{{ $totalMessages }}</div>
        <div class="text-gray-600">Total Messages</div>
        <div class="text-xs text-gray-500 mt-2">
            {{ $newMessages }} new • {{ $readMessages }} read • {{ $respondedMessages }} responded
        </div>
    </div>
    
    <!-- New Messages (Important) -->
    <div class="bg-white rounded-lg shadow p-6 {{ $newMessages > 0 ? 'ring-2 ring-red-500' : '' }}">
        <div class="text-2xl font-bold {{ $newMessages > 0 ? 'text-red-600' : 'text-green-600' }}">{{ $newMessages }}</div>
        <div class="text-gray-600">New Messages</div>
        @if($newMessages > 0)
            <div class="text-xs text-red-500 mt-2">Requires attention!</div>
        @else
            <div class="text-xs text-green-500 mt-2">All caught up!</div>
        @endif
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-lg shadow mb-8">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-900">Quick Actions</h2>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="{{ route('admin.courses.create') }}" 
               class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <div>
                    <h3 class="font-medium text-gray-900">Create New Course</h3>
                    <p class="text-sm text-gray-600">Add a new course to your catalog</p>
                </div>
            </a>

            <a href="{{ route('admin.courses.index') }}" 
               class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                <div>
                    <h3 class="font-medium text-gray-900">Manage Courses</h3>
                    <p class="text-sm text-gray-600">View and edit existing courses</p>
                </div>
            </a>

            <a href="{{ route('admin.messages.index') }}" 
               class="flex items-center p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors">
                <svg class="w-8 h-8 text-orange-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <div>
                    <h3 class="font-medium text-gray-900">Contact Messages</h3>
                    <p class="text-sm text-gray-600">View and respond to customer inquiries</p>
                    @if($newMessages > 0)
                        <span class="inline-block px-2 py-1 text-xs font-semibold text-red-600 bg-red-100 rounded-full mt-1">{{ $newMessages }} new</span>
                    @endif
                </div>
            </a>

            <a href="/" 
               class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                <svg class="w-8 h-8 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
                <div>
                    <h3 class="font-medium text-gray-900">View Site</h3>
                    <p class="text-sm text-gray-600">See how your site looks to visitors</p>
                </div>
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Recent Courses -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900">Recent Courses</h2>
                <a href="{{ route('admin.courses.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
            </div>
        </div>
        <div class="p-6">
            @forelse($recentCourses as $course)
                <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-b-0">
                    <div class="flex-1">
                        <h3 class="font-medium text-gray-900">{{ $course->title }}</h3>
                        <p class="text-sm text-gray-600">{{ Str::limit($course->description, 50) }}</p>
                        <div class="flex items-center mt-1">
                            <span class="inline-block px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">
                                {{ ucfirst($course->category) }}
                            </span>
                            <span class="text-xs text-gray-500 ml-2">{{ $course->courseContents->count() }} content(s)</span>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 ml-4">
                        <a href="{{ route('admin.content.index', $course) }}" 
                           class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded hover:bg-blue-200">
                            Manage Content
                        </a>
                        <a href="{{ route('admin.content.create', $course) }}" 
                           class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded hover:bg-green-200">
                            Add Content
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500">
                    <p>No courses yet.</p>
                    <a href="{{ route('admin.courses.create') }}" class="text-blue-600 hover:text-blue-800">Create your first course</a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Recent Course Content -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Recent Course Content</h2>
        </div>
        <div class="p-6">
            @forelse($recentContent as $content)
                <div class="flex items-start justify-between py-3 border-b border-gray-100 last:border-b-0">
                    <div class="flex-1">
                        <h3 class="font-medium text-gray-900">{{ $content->course->title }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ Str::limit($content->objectives, 60) }}</p>
                        <div class="flex items-center mt-2">
                            <span class="text-xs text-gray-500">
                                Updated {{ $content->updated_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center space-x-1 ml-4">
                        <a href="{{ route('admin.content.edit', [$content->course, $content]) }}" 
                           class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded hover:bg-yellow-200">
                            Edit
                        </a>
                        <a href="{{ route('course-content.show', $content) }}" 
                           class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200">
                            View
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500">
                    <p>No course content yet.</p>
                    @if($recentCourses->count() > 0)
                        <p class="mt-2">
                            <a href="{{ route('admin.content.create', $recentCourses->first()) }}" class="text-blue-600 hover:text-blue-800">
                                Add content to {{ $recentCourses->first()->title }}
                            </a>
                        </p>
                    @endif
                </div>
            @endforelse
        </div>
    </div>

    <!-- Recent Contact Messages -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900">Recent Contact Messages</h2>
                <a href="{{ route('admin.messages.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
            </div>
        </div>
        <div class="p-6">
            @forelse($recentMessages as $message)
                <div class="flex items-start justify-between py-3 border-b border-gray-100 last:border-b-0">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2">
                            <h3 class="font-medium text-gray-900">{{ $message->name }}</h3>
                            <span class="inline-block px-2 py-1 text-xs rounded-full 
                                {{ $message->status === 'new' ? 'bg-red-100 text-red-700' : 
                                   ($message->status === 'read' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700') }}">
                                {{ ucfirst($message->status) }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">{{ $message->contact_email }}</p>
                        <p class="text-sm text-gray-600">{{ Str::limit($message->message, 60) }}</p>
                        <div class="flex items-center mt-2">
                            <span class="text-xs text-gray-500">
                                {{ $message->created_at->diffForHumans() }}
                            </span>
                            <span class="text-xs text-gray-400 mx-2">•</span>
                            <span class="text-xs text-gray-500">
                                {{ ucfirst(str_replace('_', ' ', $message->issue_related_to)) }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center space-x-1 ml-4">
                        <a href="{{ route('admin.messages.show', $message) }}" 
                           class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded hover:bg-blue-200">
                            View
                        </a>
                        @if($message->status === 'new')
                            <form action="{{ route('admin.messages.mark-read', $message) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded hover:bg-yellow-200">
                                    Mark Read
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500">
                    <p>No contact messages yet.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection 