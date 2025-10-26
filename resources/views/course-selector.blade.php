@extends('layouts.app')

@section('title', 'Course Selector - EZY Skills')

@section('content')
<style>
.rectangle-850 {
    position: absolute;
    width: 674px;
    height: 856px;
    left: 154px;
    top: 433px;
    background: #FDFDFD;
    box-shadow: 0px 4px 17px 3px rgba(0, 0, 0, 0.19);
    border-radius: 43px;
}

@media (max-width: 1024px) {
    .rectangle-850 {
        position: relative;
        left: 0;
        top: 0;
        width: 100%;
        max-width: 674px;
        margin: 0 auto;
        height: auto;
        min-height: 500px;
    }
}
</style>

<!-- Hero Section -->
<div class="relative bg-gray-50 py-12">
    <!-- Main Content -->
    <div class="container mx-auto px-4">
        <!-- Page Title -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-blue-900 mb-4">
                Choose The <span class="text-orange-500">Course</span>
            </h1>
        </div>

        <!-- Side by Side Container -->
        <div class="flex flex-col lg:flex-row items-center justify-center gap-8 lg:gap-16 mb-12">
            <!-- Card Section -->
            <div class="relative">
                <!-- Rectangle 850 Card -->
                <div class="w-full max-w-4xl bg-white p-16 rounded-[43px] shadow-[0px_4px_17px_3px_rgba(0,0,0,0.19)] min-h-[550px] flex items-center" style="width: 674px; height: 856px; top: 433px; left: 154px;" >
                    <div class="max-w-2xl mx-auto w-full">
                        <h2 class="text-2xl font-semibold text-gray-800 mb-12 text-center">
                            Ok, let me help you
                        </h2>
                        
                        <!-- Buttons - Horizontally Oriented -->
                        <div class="flex flex-row space-x-4 justify-center">
                            <button class="bg-orange-500 hover:bg-orange-600 text-white font-semibold rounded-3xl transition-colors text-lg shadow-lg flex items-center justify-center" style="width: 225px; height: 379px;">
                                Discover Course
                            </button>
                            
                            <button class="flex-1 bg-white border-2 border-blue-600 text-blue-600 hover:bg-blue-50 font-semibold py-12 px-8 rounded-3xl transition-colors text-lg shadow-lg min-h-[120px] flex items-center justify-center">
                                Suggest Course
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Illustration Section -->
            <div class="flex-shrink-0">
                <img src="{{ asset('images/Group.png') }}" alt="Course Selection Illustration" class="max-w-md h-auto">
            </div>
        </div>
    </div>
</div>
@endsection