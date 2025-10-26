@extends('layouts.app')

@section('title', ' - EZY Skills')

@push('styles')

<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@section('content')
<div class="home-page">
      <div class="div">
        <header class="header">
          <nav class="navbar">
            <div class="logo-section">
              <img src="{{ asset('images/image 1.png') }}" alt="EZY Skills Logo" class="logo">
              
            </div>
            
            <div class="nav-links">
              <a href="{{ route('home') }}">Home</a>
              <a href="{{ route('course-selector') }}">Course Selector</a>
              <a href="{{ route('about') }}">About</a>
              <a href="{{ route('courses') }}">Courses</a>
              <a href="{{ route('contact') }}">Contact</a>
              <a href="{{ route('pricing') }}">Pricing</a>
              <a href="{{ route('faq') }}">FAQ</a>
            </div>
            
            <div class="nav-buttons">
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
           
              <a href="{{ route('login') }}" class="btn login">Log In</a>
              <a href="{{ route('register') }}" class="btn create">Create Account</a>
            @endif
            </div>
          </nav>
        </header>
        <div class="overlap">
          <p class="skill-your-way-up-to">Skill Your Way<br />up To Success With Us</p>
          <div class="overlap-group">
            <p class="get-the-skills-you">Get the skills you need for<br />the future of work.</p>
            <div class="ellipse"></div>
            <img class="img" src="https://c.animaapp.com/mdikibwrGKld1w/img/ellipse-3-1.svg" />
            <img
              class="pretty-woman-with"
              src="https://c.animaapp.com/mdikibwrGKld1w/img/pretty-woman-with-modern-laptop-sitting-floor-with-win-gesture-g.png"
            />
            <div class="group">
              <div class="overlap-2">
                <div class="rectangle"></div>
                <div class="group-2">
                  <div class="data-analyst-wrapper">
                    <img class="data-analyst" src="https://c.animaapp.com/mdikibwrGKld1w/img/data-analyst.png" />
                  </div>
                  <div class="text-wrapper">Data Analyst</div>
                  <div class="text-wrapper-2">2145 Reviews</div>
                  <div class="compound-path-wrapper">
                    <img class="compound-path" src="https://c.animaapp.com/mdikibwrGKld1w/img/-compound-path--1.svg" />
                  </div>
                </div>
                <div class="group-3">
                  <div class="web-design-wrapper">
                    <img class="web-design" src="https://c.animaapp.com/mdikibwrGKld1w/img/web-design.png" />
                  </div>
                  <div class="text-wrapper-3">Website Design</div>
                  <div class="text-wrapper-2">2145 Reviews</div>
                  <img class="group-4" src="https://c.animaapp.com/mdikibwrGKld1w/img/-group-.png" />
                </div>
                <div class="overlap-wrapper">
                  <div class="div-wrapper"><div class="text-wrapper-4">Best seller</div></div>
                </div>
              </div>
            </div>
          </div>
          <div class="search-components">
            <div class="search-box"><p class="p">Search the course you want</p></div>
            <button class="button"><div class="text-wrapper-5">Search</div></button>
          </div>
          <div class="overlap-3"><div class="text-wrapper-6">Cloud Computing</div></div>
          <div class="overlap-4"><div class="text-wrapper-7">Cyber Security</div></div>
          <div class="overlap-5"><div class="text-wrapper-8">DevOps</div></div>
          <div class="overlap-6"><div class="text-wrapper-9">Data Science</div></div>
          <div class="overlap-7"><div class="text-wrapper-10">Software Testing</div></div>
        </div>
        <p class="meet-our">
          <span class="span">Meet Our Professional<br /></span>
          <span class="text-wrapper-11">Mentors &amp; Trainers</span>
        </p>
        <div class="overlap-8">
          <div class="text-wrapper-12">01</div>
          <div class="text-wrapper-13">02</div>
          <img class="group-5" src="https://c.animaapp.com/mdikibwrGKld1w/img/group.png" />
          <img class="group-6" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-1.png" />
          <p class="text-wrapper-14">Skill Development Schemes For All</p>
        </div>
        <div class="text-wrapper-15">Colleges/Universities</div>
        <div class="text-wrapper-16">Startups</div>
        <div class="text-wrapper-17">Individuals/Working Professionals</div>
        <div class="text-wrapper-18">Corporates</div>
        <div class="text-wrapper-19">03</div>
        <div class="overlap-9">
          <div class="overlap-10">
            <img class="ornament" src="https://c.animaapp.com/mdikibwrGKld1w/img/ornament-11.png" />
            <div class="rectangle-2"></div>
            <div class="text-wrapper-20">70%</div>
            <p class="students-secured">Students Secured<br />Jobs in Level 1<br />Companies</p>
          </div>
          <div class="overlap-11">
            <div class="text-wrapper-21">100</div>
            <div class="students-trained">Students<br />Trained</div>
            <img class="vector" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector.png" />
          </div>
          <div class="overlap-12">
            <div class="text-wrapper-21">50</div>
            <div class="courses-available">Courses<br />Available</div>
            <img class="group-7" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-8.png" />
          </div>
          <p class="our-achievements">
            <span class="text-wrapper-22">Our</span> <span class="text-wrapper-23"> Achievements</span>
          </p>
          <img class="group-8" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-2194.png" />
        </div>
        <div class="text-wrapper-24">04</div>
        <div class="text-wrapper-25">WHO CAN JOIN</div>
        <img class="group-9" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-2147.png" />
        <img class="group-10" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-2.png" />
        <img class="group-11" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-3.png" />
        <img class="frame" src="https://c.animaapp.com/mdikibwrGKld1w/img/frame-2.svg" />
        <div class="overlap-13">
          <img class="ellipse-2" src="https://c.animaapp.com/mdikibwrGKld1w/img/ellipse-3.png" />
          <div class="rectangle-3"></div>
          <div class="rectangle-4"></div>
          <div class="text-wrapper-26">How It Works</div>
          <img class="group-12" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-2006.png" />
          <div class="overlap-group-wrapper">
            <div class="overlap-14">
              <div class="group-13">
                <div class="text-wrapper-27">Assessment Aptitude Test Interview</div>
                <p class="text-wrapper-28">Hands on Practice Scenarios, Test Cases</p>
                <p class="soft-skills-business">Soft Skills &amp; Business Training</p>
                <div class="text-wrapper-29">Daily, Weekly, Monthly Assessments</div>
                <div class="text-wrapper-30">Real Time Project Hackathons</div>
                <div class="assessment-guidance">Assessment Guidance<br />&amp; Monitoring</div>
                <img class="group-14" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-2133.png" />
                <img class="group-15" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-2132.png" />
                <img class="group-16" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-2131.png" />
                <img class="group-17" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-2130.png" />
                <img class="group-18" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-2129.png" />
                <img class="group-19" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-2128.png" />
                <div class="text-wrapper-31">01</div>
                <div class="text-wrapper-32">02</div>
                <div class="text-wrapper-33">03</div>
                <div class="text-wrapper-34">04</div>
                <div class="text-wrapper-35">05</div>
                <div class="text-wrapper-36">06</div>
                <img class="vector-stroke" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-2--stroke-.svg" />
                <img class="vector-stroke-2" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-2--stroke-.svg" />
                <img class="vector-stroke-3" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-2--stroke-.svg" />
                <img class="vector-stroke-4" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-2--stroke-.svg" />
                <img class="vector-stroke-5" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-2--stroke-.svg" />
                <img class="vector-stroke-6" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-2--stroke-.svg" />
                <img class="vector-stroke-7" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-2--stroke-.svg" />
              </div>
              <div class="group-20">
                <div class="overlap-group-2"><div class="text-wrapper-37">Job Seeker</div></div>
                <div class="overlap-15"><div class="text-wrapper-38">Employed</div></div>
              </div>
            </div>
          </div>
        </div>
        <img class="group-21" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-2148.png" />
        <div class="overlap-16">
          <div class="overlap-17">
            <p class="our-certifications">
              <span class="text-wrapper-22">Our</span> <span class="text-wrapper-23"> Certifications</span>
            </p>
            <div class="overlap-18">
              <img class="frame-2" src="https://c.animaapp.com/mdikibwrGKld1w/img/frame-1.png" />
              <div class="rectangle-5"></div>
              <div class="text-wrapper-39">Sandeep</div>
              <div class="net-azure">.Net &amp; Azure</div>
              <img class="vector-2" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-6.svg" />
              <img class="vector-3" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-6.svg" />
              <img class="vector-4" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-6.svg" />
              <img class="vector-5" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-6.svg" />
              <img class="vector-6" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-6.svg" />
              <div class="time-session"><div class="element-min-session">375 Students</div></div>
              <div class="element-min-session-wrapper"><div class="element-min-session">72 Reviews</div></div>
              <div class="modul"><div class="element-modul">39 Modules</div></div>
              <div class="element-modul-wrapper">
                <p class="element-modul-2">
                  Sandeep is a Software Developer who expertised in .NET &amp; Azure<br />for more than 24 years and
                  training 100’s of students to<br />accompolish their goals &amp; dreams.
                </p>
              </div>
              <img class="vector-7" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-1.png" />
              <img class="vector-8" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-2.png" />
              <div class="rectangle-6"></div>
              <div class="text-wrapper-40">BEST TRAINER</div>
              <img class="image" src="https://c.animaapp.com/mdikibwrGKld1w/img/image-16.png" />
              <img class="group-22" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-9.png" />
            </div>
          </div>
          <div class="overlap-19">
            <div class="overlap-20">
              <div class="text-wrapper-41">Sudhansu</div>
              <p class="cloud-cyber-security">Cloud &amp; Cyber Security, Forensic</p>
            </div>
            <img class="vector-9" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-6.svg" />
            <img class="vector-10" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-6.svg" />
            <img class="vector-11" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-6.svg" />
            <img class="vector-12" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-6.svg" />
            <img class="vector-13" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-6.svg" />
            <div class="time-session-2"><div class="element-min-session">169 Students</div></div>
            <div class="time-session-3"><div class="element-min-session">38 Reviews</div></div>
            <div class="modul-2"><div class="element-modul">27 Modules</div></div>
            <div class="modul-3">
              <p class="element-modul-3">
                Sudhansu is a Software Developer who expertised in Cloud security,<br />Cyber Security, Data Center
                &amp; Forensic for more than 22 years and training 100’s of students to accompolish their goals &amp;
                dreams.
              </p>
            </div>
            <img class="vector-14" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-42.svg" />
            <img class="vector-15" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-7.svg" />
            <img class="frame-3" src="https://c.animaapp.com/mdikibwrGKld1w/img/frame.svg" />
          </div>
        </div>
        <p class="our-collaborations">
          <span class="text-wrapper-22">Our</span> <span class="text-wrapper-23"> Collaborations</span>
        </p>
        <img class="group-23" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-4.png" />
        <img class="group-24" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-5.png" />
        <img class="group-25" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-6.png" />
        <img class="group-26" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-7.png" />
           <div class="overlap-21">
          <img class="group-27" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-2180.png" />
          <p class="subscribe-to-our-new">
            Let Us build your career together Be the first person to transform yourself with our unique &amp; world
            class corporate level trainings.
          </p>
          <div class="text-wrapper-42">Subscribe Our Newsletter</div>
          <div class="group-28">
            <div class="overlap-22">
              <div class="location-on">
                <img class="vector-16" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-46.svg" />
                <img class="vector-17" />
              </div>
              <p class="contact-us">
                <span class="text-wrapper-43">Contact </span> <span class="text-wrapper-44">Us</span>
              </p>
              <p class="navakethan-complex">
                Navakethan Complex,<br />6th Floor, 605, 606 A&amp;P opp,<br />CLock Tower, SD Road,<br />Secunderabad,
                Telangana<br />500003
              </p>
            </div>
            <div class="mail">
              <img class="vector-18" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-14.svg" />
              <img class="vector-19" />
            </div>
            <div class="phone">
              <img class="vector-20" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-15.svg" />
            </div>
            <div class="overlap-23">
              <div class="text-wrapper-45">info@ezyskills.in</div>
              <div class="element">+91 8428448903<br />+91 9475484959</div>
            </div>
          </div>
          <div class="group-29">
            <div class="overlap-24">
              <p class="quick-links">
                <span class="text-wrapper-43">Quick</span>
                <span class="text-wrapper-46">&nbsp;</span>
                <span class="text-wrapper-44">Links</span>
              </p>
              <div class="flexcontainer">
                <p class="text">
                  <span class="text-wrapper-47">Home<br /></span>
                </p>
                <p class="text">
                  <span class="text-wrapper-47">Our Story<br /></span>
                </p>
                <p class="text">
                  <span class="text-wrapper-47">Best Courses<br /></span>
                </p>
                <p class="text">
                  <span class="text-wrapper-47">Your FAQ’s<br /></span>
                </p>
                <p class="text">
                  <span class="text-wrapper-47">Cancellation &amp; Refunds<br /></span>
                </p>
                <p class="text">
                  <span class="text-wrapper-47">Contact US<br /></span>
                </p>
                <p class="text"><span class="text-wrapper-47"></span></p>
              </div>
            </div>
          </div>
          <div class="form">
            <div class="overlap-25">
              <div class="overlap-26">
                <div class="rectangle-7"></div>
                <div class="submit">
                  <div class="ic-keyboard-arrow-wrapper">
                    <div class="ic-keyboard-arrow">
                      <img class="path" src="https://c.animaapp.com/mdikibwrGKld1w/img/path-1.svg" />
                      <img class="path-2" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="email-address">Your Email address</div>
            </div>
          </div>
          <div class="element-facebook"></div>
          <div class="element-twitter"></div>
          <img class="element-instagram" src="https://c.animaapp.com/mdikibwrGKld1w/img/004-instagram.png" />
          <img class="linkedin" src="https://c.animaapp.com/mdikibwrGKld1w/img/linkedin.svg" />
          <img class="union" src="https://c.animaapp.com/mdikibwrGKld1w/img/union.svg" />
        </div>
        
        <div class="group-30" id="carousel-indicators">
          <div class="rectangle-8 indicator active" data-slide="0"></div>
          <div class="rectangle-9 indicator" data-slide="1"></div>
          <div class="rectangle-10 indicator" data-slide="2"></div>
          <div class="rectangle-11 indicator" data-slide="3"></div>
        </div>
        <p class="world-s-first-AI">
          <span class="text-wrapper-48">World’s<br />First AI Based<br /></span>
          <span class="text-wrapper-49">Online Learning<br />Platform</span>
          <span class="text-wrapper-48">&nbsp;</span>
        </p>
        <div class="group-31" id="image-carousel">
          <img class="group-32 carousel-image active" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-2226.png" data-slide="0" />
          <img class="group-33 carousel-image" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-2227.png" data-slide="1" />
          <img class="group-34 carousel-image" src="https://c.animaapp.com/mdikibwrGKld1w/img/group-2228.png" data-slide="2" />
          <img class="carousel-image" src="{{ asset('images/ai-scenario-4.png') }}" data-slide="3" />
        </div>
        <div class="overlap-27">
          <div class="overlap-28">
            <div class="text-wrapper-41">Ruchika Tuteja</div>
            <div class="text-wrapper-50">UIUX Trainer</div>
          </div>
          <img class="vector-9" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-6.svg" />
          <img class="vector-10" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-6.svg" />
          <img class="vector-11" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-6.svg" />
          <img class="vector-12" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-6.svg" />
          <img class="vector-13" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-6.svg" />
          <div class="time-session-2"><div class="element-min-session">212 Students</div></div>
          <div class="time-session-3"><div class="element-min-session">65 Reviews</div></div>
          <div class="modul-2"><div class="element-modul">44 Modules</div></div>
          <div class="modul-4">
            <p class="element-modul-4">
              I have 9 years of experience in Fullstack development. Have worked on multiple projects on.&nbsp;&nbsp;I
              can provide realtime simulation of these various development languages and framework by means of multiple
              projects. Can provide guidance...
            </p>
          </div>
          <img class="vector-14" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-42.svg" />
          <img class="vector-15" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-7.svg" />
        </div>
        <div class="group-35">
          <img class="image-2" src="https://c.animaapp.com/mdikibwrGKld1w/img/image-17.png" />
          <img class="pngegg" src="https://c.animaapp.com/mdikibwrGKld1w/img/pngegg--8--1.png" />
          <img class="image-3" src="https://c.animaapp.com/mdikibwrGKld1w/img/image-18.png" />
          <img class="image-4" src="https://c.animaapp.com/mdikibwrGKld1w/img/image-19.png" />
        </div>
        <div class="group-36">
          <div class="group-37">
            <div class="overlap-group-3"><div class="text-wrapper-51">View All Courses</div></div>
          </div>
          <p class="popoular-courses">
            <span class="text-wrapper-22">Popoular</span> <span class="text-wrapper-23"> Courses</span>
          </p>
          @php
            $cardClasses = [
              'overlap-29', 'overlap-33', 'overlap-34', 'overlap-35', 
              'overlap-36', 'overlap-37', 'overlap-38', 'overlap-39'
            ];
            $shapeClasses = ['shape', 'shape-2', 'shape', 'shape-2', 'shape-3', 'shape-2', 'shape-3', 'shape-2'];
            $titleClasses = ['introduction-basic-p', 'introduction-basic-p-2', 'introduction-basic-p', 'introduction-basic-p', 'introduction-basic-p', 'introduction-basic-p-3', 'introduction-basic-p-2', 'introduction-basic-p-2'];
            $descClasses = ['a-javascript-based', 'text-wrapper-52', 'text-wrapper-53', 'text-wrapper-52', 'an-open-source-model', 'the-process-of', 'text-wrapper-53', 'text-wrapper-52'];
            $groupClasses = ['group-38', 'group-39', 'group-41', 'group-42', 'group-43', 'group-44', 'group-43', 'group-44'];
          @endphp

          @foreach($courses as $index => $course)
            @if($index < 8)
              <div class="{{ $cardClasses[$index] ?? 'overlap-29' }}">
                @if($index == 0 || $index == 2)
                  <div class="class-info-wrapper">
                    <div class="class-info">
                      <div class="overlap-group-4">
                        <img class="course-image" src="https://c.animaapp.com/mdikibwrGKld1w/img/course-image.svg" />
                        <div class="{{ $shapeClasses[$index] ?? 'shape' }}"></div>
                        <div class="{{ $titleClasses[$index] ?? 'introduction-basic-p' }}">{{ $course->title }}</div>
                      </div>
                    </div>
                  </div>
                  @if($index == 0)
                    <img class="image-5" src="https://c.animaapp.com/mdikibwrGKld1w/img/image-6.png" />
                  @elseif($index == 2)
                    <img class="group-40"src="{{ $course->image_path ? asset($course->image_path) : 'https://c.animaapp.com/mdikibwrGKld1w/img/group-12.png' }}" />
                  @endif
                @else
                  <img class="course-image{{ $index == 4 || $index == 6 ? '-2' : '' }}" src="https://c.animaapp.com/mdikibwrGKld1w/img/course-image.svg" />
                  <div class="{{ $shapeClasses[$index] ?? 'shape-2' }}"></div>
                  <div class="{{ $titleClasses[$index] ?? 'introduction-basic-p-2' }}">{{ $course->title }}</div>
                  @if($index == 1)
                    <img class="image-6" src="{{ $course->image_path ? asset($course->image_path) : 'https://c.animaapp.com/mdikibwrGKld1w/img/image-6.png' }}" />
                  @elseif($index == 3)
                    <img class="image-7" src="{{ $course->image_path ? asset($course->image_path) : 'https://c.animaapp.com/mdikibwrGKld1w/img/image-7.png' }}" />
                  @elseif($index == 4)
                    <img class="image-8" src="{{ $course->image_path ? asset($course->image_path) : 'https://c.animaapp.com/mdikibwrGKld1w/img/image-8.png' }}" />
                  @elseif($index == 5)
                    <img class="image-9"src="{{ $course->image_path ? asset($course->image_path) : 'https://c.animaapp.com/mdikibwrGKld1w/img/image-9.png' }}" />
                  @elseif($index == 6)
                    <img class="image-10" src="{{ $course->image_path ? asset($course->image_path) : 'https://c.animaapp.com/mdikibwrGKld1w/img/image-10.png' }}" />
                  @elseif($index == 7)
                    <img class="group-45" src="{{ $course->image_path ? asset($course->image_path) : 'https://c.animaapp.com/mdikibwrGKld1w/img/group-2145.png' }}" />
                  @endif
                @endif
                
                <p class="{{ $descClasses[$index] ?? 'text-wrapper-52' }}">
                  {{ $course->description }}
                </p>
                
                <div class="{{ $groupClasses[$index] ?? 'group-38' }}">
                  <div class="overlap-30">
                    <img class="vector-21" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-5.svg" />
                    <div class="modul-5"><div class="element-modul-5">{{ $index == 5 ? 'Demo' : 'Live Demo' }}</div></div>
                    <div class="rectangle-12"></div>
                  </div>
                  <div class="overlap-31">
                    <div class="modul-6"><div class="element-modul-5">Enroll Now</div></div>
                    <img class="vector-22" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-{{ $index == 0 || $index == 1 ? '4' : ($index == 2 || $index == 3 ? '10' : '9') }}.svg" />
                    <div class="rectangle-12"></div>
                  </div>
                  <div class="overlap-32">
                    <div class="rectangle-13"></div>
                    <img class="vector-23" src="https://c.animaapp.com/mdikibwrGKld1w/img/vector-3.svg" />
                    <div class="modul-7"><div class="element-modul-{{ $index == 0 || $index == 1 || $index == 2 ? '6' : '7' }}">Download Curriculam</div></div>
                  </div>
                </div>
              </div>
            @endif
          @endforeach
        </div>
      </div>
    </div>


@endsection

@push('scripts')
<style>
/* Carousel Animation Styles */
.carousel-image {
    opacity: 0;
    transition: opacity 0.8s ease-in-out;
    position: absolute;
    top: 0;
    left: 0;
}

.carousel-image.active {
    opacity: 1;
}

.indicator {
    transition: all 0.3s ease;
    cursor: pointer;
}

.indicator.active {
    transform: scale(1.2);
    background-color: #ff8b36 !important;
    box-shadow: 0 0 10px rgba(255, 139, 54, 0.5);
}

#image-carousel {
    position: relative;
    overflow: hidden;
}

/* Animation for smooth sliding effect */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.carousel-image.slide-in {
    animation: slideIn 0.8s ease-out;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const images = document.querySelectorAll('.carousel-image');
    const indicators = document.querySelectorAll('.indicator');
    let currentSlide = 0;
    const totalSlides = images.length;
    let isTransitioning = false;

    // Function to show specific slide
    function showSlide(index) {
        if (isTransitioning) return;
        
        isTransitioning = true;
        
        // Remove active class from all images and indicators
        images.forEach(img => {
            img.classList.remove('active', 'slide-in');
        });
        indicators.forEach(indicator => {
            indicator.classList.remove('active');
        });
        
        // Add active class to current slide
        setTimeout(() => {
            images[index].classList.add('active', 'slide-in');
            indicators[index].classList.add('active');
            currentSlide = index;
            
            setTimeout(() => {
                isTransitioning = false;
            }, 300);
        }, 100);
    }

    // Function to go to next slide
    function nextSlide() {
        const next = (currentSlide + 1) % totalSlides;
        showSlide(next);
    }

    // Add click handlers to indicators
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => {
            showSlide(index);
        });
    });

    // Auto-advance slides every 4 seconds
    setInterval(nextSlide, 4000);

    // Initialize first slide
    showSlide(0);
    
    console.log('AI Scenarios carousel initialized with', totalSlides, 'slides');
});
</script>
@endpush
