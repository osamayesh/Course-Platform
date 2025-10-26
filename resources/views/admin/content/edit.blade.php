@extends('admin.layout')

@section('title', 'Edit Course Content - Admin Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Edit Course Content</h1>
    <p class="text-gray-600">Update content for: {{ $course->title }}</p>
</div>

<div class="bg-white rounded-lg shadow">
    <form method="POST" action="{{ route('admin.content.update', [$course, $content]) }}" class="p-6">
        @csrf
        @method('PUT')
        
        <!-- About the Course -->
        <div class="mb-6">
            <label for="about_the_course" class="block text-sm font-medium text-gray-700 mb-2">About the Course</label>
            <textarea id="about_the_course" 
                      name="about_the_course" 
                      rows="4"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                      placeholder="Describe what this course is about...">{{ old('about_the_course', $content->about_the_course) }}</textarea>
        </div>

        <!-- Course Logo -->
        <div class="mb-6">
            <label for="course_logo" class="block text-sm font-medium text-gray-700 mb-2">Course Logo (URL)</label>
            <input type="url" 
                   id="course_logo" 
                   name="course_logo" 
                   value="{{ old('course_logo', $content->course_logo) }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                   placeholder="https://example.com/logo.png">
        </div>
        
        <!-- Objectives -->
        <div class="mb-6">
            <label for="objectives" class="block text-sm font-medium text-gray-700 mb-2">Objectives</label>
            <textarea id="objectives" 
                      name="objectives" 
                      rows="6"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                      placeholder="Enter course objectives..."
                      required>{{ old('objectives', $content->objectives) }}</textarea>
        </div>

        <!-- Course Content -->
        <div class="mb-6">
            <label for="course_content" class="block text-sm font-medium text-gray-700 mb-2">Course Content</label>
            <textarea id="course_content" 
                      name="course_content" 
                      rows="8"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                      placeholder="Describe the course content details...">{{ old('course_content', $content->course_content) }}</textarea>
        </div>

        <!-- Projects -->
        <div class="mb-6">
            <label for="projects" class="block text-sm font-medium text-gray-700 mb-2">Projects</label>
            <textarea id="projects" 
                      name="projects" 
                      rows="6"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                      placeholder="Describe the projects students will work on...">{{ old('projects', $content->projects) }}</textarea>
        </div>

        <!-- Tools -->
        <div class="mb-6">
            <label for="tools" class="block text-sm font-medium text-gray-700 mb-2">Tools (JSON Format)</label>
            <textarea id="tools" 
                      name="tools" 
                      rows="4"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                      placeholder='[{"name": "Angular", "icon_url": "https://example.com/angular-icon.png"}, {"name": "VS Code", "icon_url": "https://example.com/vscode-icon.png"}]'>{{ old('tools', is_array($content->tools) ? json_encode($content->tools) : $content->tools) }}</textarea>
            <p class="text-sm text-gray-500 mt-1">Enter tools as JSON array with name and icon_url for each tool</p>
        </div>

        <!-- Platforms -->
        <div class="mb-6">
            <label for="platforms" class="block text-sm font-medium text-gray-700 mb-2">Platforms (JSON Format)</label>
            <textarea id="platforms" 
                      name="platforms" 
                      rows="4"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                      placeholder='[{"name": "Docker", "icon_url": "https://example.com/docker-icon.png"}, {"name": "AWS", "icon_url": "https://example.com/aws-icon.png"}]'>{{ old('platforms', is_array($content->platforms) ? json_encode($content->platforms) : $content->platforms) }}</textarea>
            <p class="text-sm text-gray-500 mt-1">Enter platforms as JSON array with name and icon_url for each platform</p>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
            <a href="{{ route('admin.content.index', $course) }}" 
               class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</a>
            <button type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                Update Content
            </button>
        </div>
    </form>
</div>
@endsection 