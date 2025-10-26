@extends('layouts.app')

@section('title', 'FAQ - EZY Skills')

@section('content')
@php
// FAQ questions and answers data
$faqItems = [
    [
        'question' => 'Who is eligible for this program?',
        'answer' => 'Any Degree/Btech/BE/MTech final year, Passed outs, Individuals, Employees are eligible for this program.',
    ],
    [
        'question' => 'What is the duration of the program?',
        'answer' => 'The program duration varies based on the course selected. Most courses range from 3-6 months with flexible scheduling options.',
    ],
    [
        'question' => 'Do I get the assured placement?',
        'answer' => 'We provide 100% placement assistance with our dedicated placement team and industry connections.',
    ],
    [
        'question' => 'What is the basic academic percentage required to enroll for the course?',
        'answer' => 'There is no minimum percentage requirement. We believe in practical skills over academic scores.',
    ],
    [
        'question' => 'What is the execution plan of the program?',
        'answer' => 'The program includes theory sessions, hands-on practice, real-time projects, assessments, and placement preparation.',
    ],
    [
        'question' => 'Can we take this course online?',
        'answer' => 'Yes, we offer both online and offline modes with interactive live sessions and recorded content access.',
    ],
    [
        'question' => 'I am already employed, will I be eligible for the program?',
        'answer' => 'Absolutely! We have flexible timings and weekend batches specifically designed for working professionals.',
    ],
    [
        'question' => 'What If I miss the session due to an emergency?',
        'answer' => 'All sessions are recorded and available for later viewing. You can also attend makeup sessions in other batches.',
    ],
    [
        'question' => 'Do you provide any certificate after the program?',
        'answer' => 'Yes, you will receive industry-recognized certificates upon successful completion of the program.',
    ],
    [
        'question' => 'Have suggestions for us?',
        'answer' => 'We welcome your feedback! Please contact us through our support channels or email us directly.',
    ],
];

// Navigation links
$navigationLinks = [
    ['name' => 'Home', 'url' => '/'],
    ['name' => 'Course Selector', 'url' => '/course-selector'],
    ['name' => 'Courses', 'url' => '/courses'],
    ['name' => 'Pricing', 'url' => '/pricing'],
    ['name' => 'FAQ', 'url' => '/faq'],
    ['name' => 'Contact US', 'url' => '/contact'],
];

// Quick links data
$quickLinks = [
    'Home',
    'Our Story',
    'Best Courses',
    'Your FAQ\'s',
    'Cancellation & Refunds',
    'Contact US',
];
@endphp

<div class="bg-[#fcfcfc] flex flex-row justify-center w-full">
    <div class="bg-[#fcfcfc] w-full relative overflow-hidden">
        <!-- Header Section -->
        <header class="relative">
            <div class="relative">
                <img
                    class="w-full h-[810px] object-cover"
                    alt="Rectangle"
                    src="{{ asset('images/Rectangle 852.png') }}"
                />
                <img
                    class="absolute w-full h-[245px] bottom-0 left-0"
                    alt="Wave"
                    src="{{ asset('images/wave.png') }}"
                />
            </div>

            <div class="absolute top-0 left-0 w-full">
                <div class="container mx-auto px-4 py-6">
                    <div class="flex items-center justify-between">
                        <img
                            class="w-[248px] h-[118px] object-cover"
                            alt="EZY Skills Logo"
                            src="{{ asset('images/image 1.png') }}"
                        />

                        <x-ui.navigation 
                            :links="$navigationLinks" 
                            activeLink="FAQ" 
                        />

                        <div class="flex gap-4">
                            @if(Auth::check())
        <div x-data="{ open: false }" class="relative">
            <!-- User Button -->
            <button 
                @click="open = !open" 
                class="bg-orange-500 text-white px-4 py-2 text-sm font-medium rounded-md hover:bg-orange-600 transition-colors"
            >
                {{ auth()->user()->name }}
            </button>

            <!-- Dropdown Menu -->
            <div 
                x-show="open" 
                @click.outside="open = false"
                class="absolute right-0 mt-2 w-40 bg-orange-500 text-white border border-orange-600 rounded-md shadow-lg z-50"
            >
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm hover:bg-orange-600">
                        Logout
                    </button>
                </form>
            </div>
        </div>
        
    @else   
                            <x-ui.button
                                variant="outline"
                                class="h-[60px] w-[183px] text-lg font-semibold text-white border-2 border-white rounded-lg"
                            >
                                <a href="/login" class="block w-full h-full flex items-center justify-center">Log in</a>
                            </x-ui.button>
                            <x-ui.button class="h-[60px] w-[183px] text-lg font-semibold text-[#2e343d] bg-white rounded-lg">
                                <a href="/createaccount" class="block w-full h-full flex items-center justify-center">Create Account</a>
                            </x-ui.button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="absolute top-[300px] left-1/2 transform -translate-x-1/2 text-center">
                <h1 class="font-bold text-[53px] text-[#fcfcfc] tracking-[0.5px]">
                    Frequently Asked Questions
                </h1>
            </div>
        </header>

       <!-- FAQ Section -->
<section class="relative z-10 px-4 -mt-32 mb-20">
    <div class="container mx-auto">
        <div class="relative">
          

            <!-- الفورم أو الأكورديون فوق الديكور -->
            <div class="bg-white relative z-10 rounded-[30px] shadow-[10px_24px_54px_#0000000a] p-8 md:p-12">
                <x-ui.accordion 
                    :items="$faqItems" 
                    :defaultOpen="0"
                />
            </div>
        </div>
    </div>
</section>

<!-- Decorative PNG Element -->
<img
    class="absolute w-[106px] h-[402px] left-[53px] top-[1026px] z-0"
    alt="Group"
    src="{{ asset('images/Group 2147.png') }}"
/>

  <img
    class="absolute w-[226px] h-[233px] bottom-0 right-[30px] z-[1]"
    alt="Ellipse"
    src="{{ asset('images/Ellipse 3.png') }}"
  />

  <div class="h-24 md:h-48"></div>

</div>
       
    </div>
</div>
@endsection
