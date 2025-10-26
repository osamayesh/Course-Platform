@extends('admin.layout')

@section('title', 'Course Content - Admin Dashboard')

@section('content')
<div class="mb-6">
    <nav class="text-sm text-gray-600 mb-2">
        <a href="{{ route('admin.courses.index') }}" class="hover:text-blue-600">Courses</a> 
        <span class="mx-2">/</span> 
        <span class="text-gray-900">{{ $course->title }} - Content</span>
    </nav>
    
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Course Content</h1>
            <p class="text-gray-600">Manage content for "{{ $course->title }}"</p>
        </div>
        <a href="{{ route('admin.content.create', $course) }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Content
        </a>
    </div>
</div>

<!-- Course Info Card -->
<div class="bg-blue-50 rounded-lg p-4 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <h3 class="text-sm font-medium text-blue-800">Course</h3>
            <p class="text-blue-600">{{ $course->title }}</p>
        </div>
        <div>
            <h3 class="text-sm font-medium text-blue-800">Status</h3>
            <p class="text-blue-600">{{ ucfirst($course->status) }}</p>
        </div>
        <div>
            <h3 class="text-sm font-medium text-blue-800">Duration</h3>
            <p class="text-blue-600">{{ $course->duration_hours }} hours</p>
        </div>
        <div>
            <h3 class="text-sm font-medium text-blue-800">Content Items</h3>
            <p class="text-blue-600">{{ $contents->count() }} items</p>
        </div>
    </div>
</div>

<!-- Content Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    @if($contents->count() > 0)
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Section Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Free</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($contents as $content)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $content->order }}</td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $content->section_title }}</div>
                        <div class="text-sm text-gray-500">{{ Str::limit($content->content, 50) }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                            @switch($content->content_type)
                                @case('video') bg-purple-100 text-purple-800 @break
                                @case('text') bg-blue-100 text-blue-800 @break
                                @case('quiz') bg-yellow-100 text-yellow-800 @break
                                @case('assignment') bg-green-100 text-green-800 @break
                                @default bg-gray-100 text-gray-800
                            @endswitch">
                            {{ ucfirst($content->content_type) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $content->duration_minutes }} min</td>
                    <td class="px-6 py-4">
                        @if($content->is_free)
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                Free
                            </span>
                        @else
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                Paid
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm font-medium">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('admin.content.show', [$course, $content]) }}" 
                               class="text-blue-600 hover:text-blue-900">View</a>
                            <a href="{{ route('admin.content.edit', [$course, $content]) }}" 
                               class="text-indigo-600 hover:text-indigo-900">Edit</a>
                            <form method="POST" action="{{ route('admin.content.destroy', [$course, $content]) }}" 
                                  onsubmit="return confirm('Are you sure you want to delete this content?')" 
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $contents->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No content yet</h3>
            <p class="text-gray-500 mb-4">Start building your course by adding content sections</p>
            <a href="{{ route('admin.content.create', $course) }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Content
            </a>
        </div>
    @endif
</div>
@endsection 