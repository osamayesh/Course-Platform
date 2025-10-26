@extends('layouts.app')

@section('title', 'Courses - EZY Skills')

@section('content')
@php
$quickLinks = [
    'Home',
    'Our Story',
    'Best Courses',
    'Your FAQ\'s',
    'Cancellation & Refunds',
    'Contact US'
];

$activeTab = request('tab', 'opened');
$currentPage = $courses->currentPage();
@endphp

<div class="bg-[#fcfcfc] min-h-screen">
  
    <main class="flex-1">
        <!-- Title Section -->
        <section class="text-center py-10">
            <h1 class="font-semibold text-5xl">
                <span class="text-[#405391]">Courses</span>
                <span class="text-[#ff914c]"> List</span>
            </h1>
        </section>

        <!-- Filters Section -->
        <section class="flex flex-wrap justify-between items-center px-8 py-4 gap-4">
            <!-- Search Bar -->
            <div class="relative w-full max-w-md">
                <form method="GET" class="flex items-center h-12 px-3.5 bg-[#f1f1f5] rounded-[10px]">
                    <svg class="w-6 h-6 text-[#686873]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607z" />
                    </svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search The Course Here"
                        class="border-none bg-transparent h-full pl-3 text-sm text-[#686873] placeholder:text-[#686873] focus:outline-none w-full"
                    />
                    @foreach(request()->except('search') as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                </form>
            </div>

            <!-- Tabs -->
            <div class="w-full max-w-2xl flex justify-center gap-2 my-4">
                @foreach($tabs as $key => $label)
                    <a href="?tab={{ $key }}&search={{ urlencode($search) }}&sort={{ $sort }}"
                       class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors
                              {{ $activeTab == $key ? 'bg-[#f98149] text-white' : 'bg-[#f1f1f5] text-[#686873] hover:bg-[#f98149] hover:text-white' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <!-- Sort Dropdown -->
            <div class="w-[294px] h-12 bg-white rounded-[10px] border border-solid border-[#f1f1f5] flex items-center px-4">
                <span class="text-[#696974] text-[15px] font-normal mr-2">Sort by:</span>
                <form method="GET" class="flex-1">
                    @foreach(request()->except('sort') as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <x-ui.select 
                        name="sort"
                        :options="$sortOptions"
                        :selected="$sort"
                        class="border-none shadow-none focus:ring-0 w-full bg-transparent"
                        onchange="this.form.submit()"
                    />
                </form>
            </div>
        </section>

        <!-- Courses Grid -->
        <section class="bg-[#f3f3f3] py-14 px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 max-w-[1800px] mx-auto">
                @forelse($courses as $course)
                    <!-- Card with rounded corners and shadow -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden max-w-sm mx-auto">
                        <!-- Top Section - Dark Blue Background with Logo -->
                        <div class="bg-[#1e3a5f] h-48 flex items-center justify-center relative">
                            @if($course->image_path)
                                <img
                                    class="w-24 h-24 object-contain"
                                    alt="{{ $course->title }} Logo"
                                    src="{{ asset($course->image_path) }}"
                                />
                            @else
                                <!-- Default logo if no image_path is set -->
                                <div class="w-24 h-24 bg-[url(https://c.animaapp.com/mdelo9yjhLBNV6/img/vector-8.svg)] bg-contain bg-no-repeat bg-center relative">
                                    <img class="absolute w-[40px] h-[50px] top-[12px] left-[12px]" alt="Vector" src="https://c.animaapp.com/mdelo9yjhLBNV6/img/vector-7.svg" />
                                </div>
                            @endif
                        </div>

                        <!-- Bottom Section - White Background with Content -->
                        <div class="bg-white p-6">
                            <!-- Category Badge -->
                            <div class="text-center mb-3">
                                <span class="inline-block bg-[#f1f1f5] text-[#686873] px-3 py-1 rounded-full text-xs font-medium">
                                    {{ $course->category }}
                                </span>
                            </div>

                            <!-- Title - Bold and Centered -->
                            <h3 class="font-bold text-[#171725] text-xl text-center mb-4 leading-tight">
                                <a href="{{ route('courses.show', $course) }}" class="hover:text-[#f98149] transition-colors">
                                    {{ $course->title }}
                                </a>
                            </h3>

                            <!-- Description - Small text, centered -->
                            <p class="text-gray-600 text-sm text-center mb-6 leading-relaxed">
                                {{ Str::limit($course->description, 120) }}
                            </p>

                            <!-- Buttons Row - Two horizontally aligned buttons -->
                            <div class="flex justify-center gap-3 mb-4">
                                <x-ui.button 
                                    variant="outline" 
                                    class="px-4 py-2 rounded-lg border-2 border-gray-300 text-gray-600 text-sm font-medium hover:border-[#f98149] hover:text-[#f98149] transition-colors flex items-center gap-2"
                                >
                                    <img class="w-4 h-4" alt="Demo Icon" src="{{ asset('images/Vector 2.png') }}" />
                                    Demo
                                </x-ui.button>
                                
                                @if($course->courseContents->first())
                                    @auth
                                        @if(session('has_chosen_plan'))
                                            <!-- User is logged in and has chosen a plan -->
                                            <a href="{{ route('course-content.show', $course->courseContents->first()) }}" 
                                               class="px-4 py-2 rounded-lg bg-[#f98149] text-white text-sm font-medium hover:bg-[#e8743a] transition-colors flex items-center gap-2">
                                                <img class="w-4 h-4" alt="Enroll Icon" src="{{ asset('images/Vector-8.png') }}" />
                                                Enroll Now
                                            </a>
                                        @else
                                            <!-- User is logged in but hasn't chosen a plan -->
                                            <a href="{{ route('pricing') }}" 
                                               class="px-4 py-2 rounded-lg bg-orange-500 text-white text-sm font-medium hover:bg-orange-600 transition-colors flex items-center gap-2">
                                                <img class="w-4 h-4" alt="Plan Icon" src="{{ asset('images/Vector-8.png') }}" />
                                                Choose Plan
                                            </a>
                                        @endif
                                    @else
                                        <!-- User is not logged in -->
                                        <a href="{{ route('login') }}" 
                                           class="px-4 py-2 rounded-lg bg-blue-500 text-white text-sm font-medium hover:bg-blue-600 transition-colors flex items-center gap-2">
                                            <img class="w-4 h-4" alt="Login Icon" src="{{ asset('images/Vector 3.png') }}" />
                                            Login Required
                                        </a>
                                    @endauth
                                @else
                                    <x-ui.button 
                                        class="px-4 py-2 rounded-lg bg-gray-400 text-white text-sm font-medium cursor-not-allowed flex items-center gap-2"
                                        disabled
                                    >
                                        <img class="w-4 h-4" alt="Enroll Icon" src="{{ asset('images/Vector 3.png') }}" />
                                        Coming Soon
                                    </x-ui.button>
                                @endif
                            </div>

                            <!-- Download Button - Pill-shaped, centered, light orange -->
                            <div class="text-center">
                                <x-ui.button class="px-6 py-3 bg-[#ffa366] rounded-full text-white text-sm font-medium hover:bg-[#ff9447] transition-colors flex items-center gap-2 mx-auto shadow-sm">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                    Download Curriculum
                                </x-ui.button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <div class="text-gray-500 text-lg mb-4">No courses found</div>
                        @if(auth()->check())
                            <a href="{{ route('admin.courses.create') }}" class="inline-block bg-[#f98149] text-white px-6 py-2 rounded-lg hover:bg-[#e8743a]">
                                Create Your First Course
                            </a>
                        @else
                            <p class="text-gray-400">Check back later for new courses!</p>
                        @endif
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-16 flex justify-center pb-8">
                <div class="flex flex-row items-center justify-center gap-4">
                    @php
                    // Ensure at least 4 page numbers show even if we have fewer pages
                    $totalPages = max($courses->lastPage(), 4);
                    @endphp
                    
                    @for ($i = 1; $i <= $totalPages; $i++)
                        <a href="{{ $i <= $courses->lastPage() ? $courses->url($i) : '#' }}"
                           class="w-10 h-10 flex items-center justify-center rounded-md
                                 {{ $i == $courses->currentPage() ? 'bg-[#ff914c] text-white' : 'border border-[#ff914c] text-[#ff914c]' }}">
                            {{ $i }}
                        </a>
                    @endfor
                </div>
            </div>
        </section>
    </main>

   
</div>
@endsection 