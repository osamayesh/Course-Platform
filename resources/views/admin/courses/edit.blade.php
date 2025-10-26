@extends('admin.layout')

@section('title', 'Edit Course - Admin Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Edit Course</h1>
    <p class="text-gray-600">Update course information</p>
</div>

<div class="bg-white rounded-lg shadow">
    <form method="POST" action="{{ route('admin.courses.update', $course) }}" class="p-6">
        @csrf
        @method('PUT')
        
        <!-- Course Title -->
        <div class="mb-6">
            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Course Title</label>
            <input type="text" 
                   id="title" 
                   name="title" 
                   value="{{ old('title', $course->title) }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                   required>
        </div>

        <!-- Description -->
        <div class="mb-6">
            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
            <textarea id="description" 
                      name="description" 
                      rows="4"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                      required>{{ old('description', $course->description) }}</textarea>
        </div>

        <!-- Image Path -->
        <div class="mb-6">
            <label for="image_path" class="block text-sm font-medium text-gray-700 mb-2">Image Path (Optional)</label>
            <input type="text" 
                   id="image_path" 
                   name="image_path" 
                   value="{{ old('image_path', $course->image_path) }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                   placeholder="images/course-image.jpg">
        </div>

        <!-- Category -->
        <div class="mb-6">
            <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
            <select id="category" name="category" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="opened" {{ old('category', $course->category) == 'opened' ? 'selected' : '' }}>Opened</option>
                <option value="coming soon" {{ old('category', $course->category) == 'coming soon' ? 'selected' : '' }}>Coming Soon</option>
                <option value="archived" {{ old('category', $course->category) == 'archived' ? 'selected' : '' }}>Archived</option>
            </select>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
            <a href="{{ route('admin.courses.index') }}" 
               class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</a>
            <button type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                Update Course
            </button>
        </div>
    </form>
</div>
@endsection 