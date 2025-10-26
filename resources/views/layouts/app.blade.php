<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EZY Skills - Course Management')</title>
    <script src="//unpkg.com/alpinejs" defer></script>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Page-specific styles -->
    @stack('styles')
    
    <style>
        body { 
            font-family: 'Inter', system-ui, -apple-system, sans-serif; 
            font-feature-settings: 'cv02', 'cv03', 'cv04', 'cv11';
        }
        nav a {
            text-decoration: none !important;
        }
        nav a:hover {
            text-decoration: none !important;
        }
        .placeholder-italic::placeholder {
            font-style: italic;
        }
        
        /* Footer Styles */
        .footer-section {
            background-color: #003F7D;
            padding: 40px 0 25px 0;
            color: #fff;
        }

        .footer-container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 40px;
            align-items: start;
        }

        /* Company Info Column */
        .footer-company {
            padding-right: 20px;
        }

        .footer-logo {
            width: 180px;
            height: auto;
            margin-bottom: 20px;
        }

        .footer-description {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            line-height: 1.6;
            color: #fff;
            margin-bottom: 20px;
            max-width: 400px;
        }

        .newsletter-section h3 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 24px;
            color: #fff;
            margin-bottom: 12px;
        }

        .newsletter-form {
            position: relative;
            max-width: 350px;
            margin-bottom: 20px;
        }

        .newsletter-input {
            width: 100%;
            height: 50px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 25px;
            padding: 0 60px 0 20px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .newsletter-input:focus {
            border-color: #ff8b36;
        }

        .newsletter-input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .newsletter-btn {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            background: #ff8b36;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s ease;
        }

        .newsletter-btn:hover {
            background: #e6743a;
        }

        .newsletter-btn img {
            width: 16px;
            height: 16px;
        }

        /* Contact Info Column */
        .footer-contact h3 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 24px;
            margin-bottom: 15px;
            color: #fff;
        }

        .footer-contact h3 .highlight {
            color: #ff8b36;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 12px;
            font-family: 'Poppins', sans-serif;
        }

        .contact-icon {
            width: 20px;
            height: 20px;
            margin-right: 12px;
            margin-top: 2px;
            opacity: 0.8;
        }

        .contact-text {
            font-size: 16px;
            line-height: 1.5;
            color: #fff;
        }

        .contact-address {
            font-size: 14px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.9);
        }

        /* Quick Links Column */
        .footer-links h3 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 24px;
            margin-bottom: 15px;
            color: #fff;
        }

        .footer-links h3 .highlight {
            color: #ff8b36;
        }

        .footer-links ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 8px;
        }

        .footer-links a {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: color 0.3s ease;
            display: block;
        }

        .footer-links a:hover {
            color: #ff8b36;
        }

        /* Social Media Icons */
        .social-media {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-icon {
            display: inline-block;
            width: 35px;
            height: 35px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s ease;
            text-decoration: none;
        }

        .social-icon:hover {
            background: #ff8b36;
        }

        .social-icon img {
            width: 18px;
            height: 18px;
            filter: brightness(0) invert(1);
        }

        /* Copyright Section */
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 25px;
            padding-top: 15px;
            text-align: center;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .contact-info-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .footer-container {
                grid-template-columns: 1fr;
                gap: 40px;
                text-align: center;
            }

            .footer-company {
                padding-right: 0;
            }

            .footer-description {
                max-width: 100%;
            }

            .newsletter-form {
                max-width: 100%;
            }
            
            .contact-hero-title {
                font-size: 36px;
                width: 90%;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    @php
    // Pages that should hide the layout header (have their own custom headers)
    $pagesWithCustomHeaders = ['contact', 'course-content','course-content2.show', 'pricing', 'faq', 'about', '/'];
    $hideHeader = collect($pagesWithCustomHeaders)->contains(function($page) {
        return request()->is($page);
    }) || request()->is('course-content/*') || request()->is('/');

    // Pages that should hide the layout footer (have their own custom footers)
    $pagesWithCustomFooters = [ 'test-contact','pricing','contact','about', '/'];
    $hideFooter = collect($pagesWithCustomFooters)->contains(function($page) {
        return request()->is($page);
    }) || request()->is('course-content/*') || request()->is('/');
    @endphp

    <!-- Header (Hidden for pages with custom headers) -->
    @unless($hideHeader)

    <header class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <img src="{{ asset('images/image 1.png') }}" alt="EZY SKILLS Logo" class="h-10 w-auto">
                </div>

                <!-- Navigation -->
                <nav class="hidden md:flex space-x-8">
                    <a href="/" class="{{ request()->is('/') ? 'text-gray-800 font-bold' : 'text-gray-700' }} hover:text-gray-800 px-3 py-2 text-sm font-medium no-underline">Home</a>
                    <a href="/course-selector" class="{{ request()->is('course-selector') ? 'text-gray-800 font-bold border-b-2 border-orange-500' : 'text-gray-700' }} hover:text-gray-800 px-3 py-2 text-sm font-medium no-underline">Course Selector</a>
                    <a href="/courses" class="text-gray-700 hover:text-gray-800 px-3 py-2 text-sm font-medium no-underline">Courses</a>
                    <a href="/pricing" class="{{ request()->is('pricing') ? 'text-gray-800 font-bold border-b-2 border-orange-500' : 'text-gray-700' }} hover:text-gray-800 px-3 py-2 text-sm font-medium no-underline">Pricing</a>
                    <a href="/faq" class="text-gray-700 hover:text-gray-800 px-3 py-2 text-sm font-medium no-underline">FAQ</a>
                    <a href="/contact" class="{{ request()->is('contact') ? 'text-gray-800 font-bold border-b-2 border-orange-500' : 'text-gray-700' }} hover:text-gray-800 px-3 py-2 text-sm font-medium no-underline">Contact Us</a>
                </nav>

                
               <!-- Auth Buttons -->
<!-- Auth Buttons -->
<!-- Auth Buttons with Dropdown -->
<div class="flex items-center space-x-4 relative">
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
                @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm hover:bg-orange-600">
                    Admin Dashboard
                </a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm hover:bg-orange-600">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    @else
        <a href="/login" class="bg-white border border-orange-500 text-orange-500 px-4 py-2 text-sm font-medium rounded-md hover:bg-orange-50 transition-colors">
            Log In
        </a>
        <a href="/createaccount" class="bg-orange-500 text-white px-4 py-2 text-sm font-medium rounded-md hover:bg-orange-600 transition-colors">
            Create Account
        </a>
    @endif
</div>


            </div>
        </div>
    </header>
    @endunless

    <!-- Main Content -->
    <main class="mb-16">
        @yield('content')
    </main>

    <!-- Footer -->
    @unless($hideFooter)
    <footer class="footer-section">
        <div class="footer-container">
            <!-- Company Info Column -->
            <div class="footer-company">
                <img class="footer-logo" src="{{ asset('images/Group 2180.png') }}" alt="EZY Skills Logo" />
                <p class="footer-description">
                    Let us build your career together. Be the first person to transform yourself with our unique & world-class corporate level trainings.
                </p>
                
                <!-- Newsletter Subscription -->
                <div class="newsletter-section">
                    <h3>Subscribe to Our Newsletter</h3>
                    <form class="newsletter-form" action="#" method="POST">
                        @csrf
                        <input type="email" class="newsletter-input" placeholder="Your email address" required>
                        <button type="submit" class="newsletter-btn">
                            <img src="{{ asset('images/ic-keyboard-arrow-right-48px.png') }}" alt="Subscribe" />
                        </button>
                    </form>
                </div>

                <!-- Social Media Icons -->
                <div class="social-media">
                    <a href="#" class="social-icon" title="Facebook">
                        <img src="{{ asset('images/001-facebook.png') }}" alt="Facebook" />
                    </a>
                    <a href="#" class="social-icon" title="Twitter">
                        <img src="{{ asset('images/003-twitter.png') }}" alt="Twitter" />
                    </a>
                    <a href="#" class="social-icon" title="Instagram">
                        <img src="{{ asset('images/004-instagram.png') }}" alt="Instagram" />
                    </a>
                    <a href="#" class="social-icon" title="LinkedIn">
                        <img src="{{ asset('images/linkedin.png') }}" alt="LinkedIn" />
                    </a>
                    <a href="#" class="social-icon" title="YouTube">
                        <img src="{{ asset('images/union.png') }}" alt="YouTube" />
                    </a>
                </div>
            </div>

            <!-- Contact Info Column -->
            <div class="footer-contact">
                <h3>Contact <span class="highlight">Us</span></h3>
                
                <div class="contact-item">
                    <img class="contact-icon" src="{{ asset('images/location_on .png') }}" alt="Location" />
                    <div class="contact-text">
                        <div class="contact-address">
                            Navakethan Complex,<br>
                            6th Floor, 605, 606 A&P opp,<br>
                            Clock Tower, SD Road,<br>
                            Secunderabad, Telangana 500003
                        </div>
                    </div>
                </div>

                <div class="contact-item">
                    <img class="contact-icon" src="{{ asset('images/mail.png') }}" alt="Email" />
                    <div class="contact-text">info@ezyskills.in</div>
                </div>

                <div class="contact-item">
                    <img class="contact-icon" src="{{ asset('images/phone.png') }}" alt="Phone" />
                    <div class="contact-text">
                        +91 8428448903<br>
                        +91 9475484959
                    </div>
                </div>
            </div>

            <!-- Quick Links Column -->
            <div class="footer-links">
                <h3>Quick <span class="highlight">Links</span></h3>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="/about">Our Story</a></li>
                    <li><a href="{{ route('courses') }}">Best Courses</a></li>
                    <li><a href="{{ route('pricing') }}">Pricing Plans</a></li>
                    <li><a href="{{ route('faq') }}">FAQ's</a></li>
                    <li><a href="/refunds">Cancellation & Refunds</a></li>
                </ul>
            </div>
        </div>

      
    </footer>
    @endunless

    <!-- Page-specific scripts -->
    @stack('scripts')
</body>


</html>