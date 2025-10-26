@extends('layouts.app')

@section('title', (isset($courseContent) && $courseContent->course ? $courseContent->course->title : 'Course Content') . ' - EZY Skills')

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Poppins:400,500,700,600" rel="stylesheet">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:400,500,700,600|Montserrat:600|Inter:600">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css">
<link rel="stylesheet" href="{{ asset('css/course-content.css') }}">
<style>
/* Auth dropdown styles */
.auth-dropdown-menu {
    opacity: 0;
    transform: translateY(-10px);
    transition: all 0.2s ease-in-out;
    pointer-events: none;
}
.auth-dropdown-menu[x-show] {
    opacity: 1;
    transform: translateY(0);
    pointer-events: auto;
}
.auth-dropdown-menu a:hover,
.auth-dropdown-menu button:hover {
    background-color: #f5f5f5 !important;
}
</style>
@endpush

@section('content')
<div class="course-page">
      <div class="div">
        <div class="overlap">
          

          <img class="rectangle" src="https://c.animaapp.com/mdikpksysscSQZ/img/rectangle-856.png" />
          <img class="img" src="https://c.animaapp.com/mdikpksysscSQZ/img/rectangle-857.png" />
          
          @if(Auth::check())
            <!-- User Dropdown -->
            <div class="group" style="position: relative;" x-data="{ open: false }">
              <div class="overlap-group" @click="open = !open" style="cursor: pointer;">
                <div class="text-wrapper">{{ Auth::user()->name ?? 'User' }}</div>
              </div>
              <!-- Dropdown Menu -->
              <div 
                x-show="open" 
                @click.outside="open = false"
                class="auth-dropdown-menu"
                style="position: absolute; top: 65px; right: 0; width: 200px; background: white; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 1000;"
                x-transition
              >
                @if(auth()->user()->role === 'admin')
                  <a href="{{ route('admin.dashboard') }}" style="display: block; padding: 12px 16px; color: #2e343d; text-decoration: none; font-family: 'Poppins', Helvetica; font-size: 16px; border-bottom: 1px solid #f0f0f0;">
                    Admin Dashboard
                  </a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                  @csrf
                  <button type="submit" style="width: 100%; text-align: left; padding: 12px 16px; background: none; border: none; color: #2e343d; font-family: 'Poppins', Helvetica; font-size: 16px; cursor: pointer;">
                    Logout
                  </button>
                </form>
              </div>
            </div>
          @else
            <div class="group">   
              <a href="{{ route('register') }}" style="text-decoration: none;">
                <div class="overlap-group"><div class="text-wrapper">Create Account</div></div>
              </a>
            </div>
            <div class="overlap-wrapper">
              <a href="{{ route('login') }}" style="text-decoration: none;">
                <div class="div-wrapper"><div class="text-wrapper-2">Log in</div></div>
              </a>
            </div>
          @endif
          
          <img class="image" src="https://c.animaapp.com/mdikpksysscSQZ/img/image-1.png" />
          @if(isset($courseContent) && $courseContent->course_logo)
            <img class="image-2" src="{{ asset($courseContent->course_logo) }}" />
          @else
            <img class="image-2" src="https://c.animaapp.com/mdikpksysscSQZ/img/image-29.png" />
          @endif
          <p class="angular-JS-basic-to">
            <span class="span">{{ isset($courseContent) && $courseContent->course ? $courseContent->course->title : 'Angular JS' }}:<br /></span>
            <span class="text-wrapper-3">{{ isset($courseContent) && $courseContent->highlight ? $courseContent->highlight : 'Basic to Advance Level Coding' }}</span>
          </p>

          <a href="/" class="home">
  <span class="text-wrapper-4">Home</span>
</a>

<a href="/course-selector" class="text-wrapper-5">Course Selector</a>

<a href="/courses" class="text-wrapper-6">Courses</a>

<a href="/faq" class="text-wrapper-7">FAQ</a>

<a href="/contact" class="text-wrapper-8">Contact US</a>

<a href="/pricing" class="text-wrapper-9">Pricing</a>
        </div>
        <div class="overlap-2">
          <img class="group-2" src="https://c.animaapp.com/mdikpksysscSQZ/img/group-2180.png" />
          <p class="subscribe-to-our-new">
            Let Us build your career together Be the first person to transform yourself with our unique & world
            class corporate level trainings.
          </p>
          <div class="text-wrapper-10">Subscribe Our Newsletter</div>
          <div class="group-3">
            <div class="overlap-3">
              <div class="location-on">
                <img class="vector" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-10.svg" />
                <img class="vector-2" />
              </div>
              <p class="contact-us"><span class="text-wrapper-3">Contact </span> <span class="span">Us</span></p>
              <p class="navakethan-complex">
                Navakethan Complex,<br />6th Floor, 605, 606 A&P opp,<br />CLock Tower, SD Road,<br />Secunderabad,
                Telangana<br />500003
              </p>
            </div>
            <div class="mail">
              <img class="vector-3" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-6.svg" />
              <img class="vector-4" />
            </div>
            <div class="phone">
              <img class="vector-5" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-11.svg" />
            </div>
            <div class="overlap-4">
              <div class="text-wrapper-11">info@ezyskills.in</div>
              <div class="element">+91 8428448903<br />+91 9475484959</div>
            </div>
          </div>
          <div class="overlap-group-wrapper">
            <div class="overlap-5">
              <p class="quick-links">
                <span class="text-wrapper-3">Quick</span>
                <span class="text-wrapper-12">&nbsp;</span>
                <span class="span">Links</span>
              </p>
              <div class="flexcontainer">
                <p class="text">
                  <span class="text-wrapper-13">Home<br /></span>
                </p>
                <p class="text">
                  <span class="text-wrapper-13">Our Story<br /></span>
                </p>
                <p class="text">
                  <span class="text-wrapper-13">Best Courses<br /></span>
                </p>
                <p class="text">
                  <span class="text-wrapper-13">Your FAQ's<br /></span>
                </p>
                <p class="text">
                  <span class="text-wrapper-13">Cancellation & Refunds<br /></span>
                </p>
                <p class="text">
                  <span class="text-wrapper-13">Contact US<br /></span>
                </p>
                <p class="text"><span class="text-wrapper-13"></span></p>
              </div>
            </div>
          </div>
          <div class="form">
            <div class="overlap-6">
              <div class="overlap-7">
                <div class="rectangle-2"></div>
                <div class="submit">
                  <div class="ic-keyboard-arrow-wrapper">
                    <div class="ic-keyboard-arrow">
                      <img class="path" src="https://c.animaapp.com/mdikpksysscSQZ/img/path.svg" />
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
          <img class="element-instagram" src="https://c.animaapp.com/mdikpksysscSQZ/img/004-instagram.png" />
          <img class="linkedin" src="https://c.animaapp.com/mdikpksysscSQZ/img/linkedin.svg" />
          <img class="union" src="https://c.animaapp.com/mdikpksysscSQZ/img/union.svg" />
        </div>
        <div class="overlap-8" style="position: relative; overflow: visible;">
          <img class="ellipse" src="https://c.animaapp.com/mdikpksysscSQZ/img/ellipse-3.svg" />
          <img class="group-4" src="https://c.animaapp.com/mdikpksysscSQZ/img/group-2196.png" />
          <div class="rectangle-3"></div>
          <div class="text-wrapper-14">Course Content</div>
          @php
          $courseContentData = [];
          try {
            if (isset($courseContent) && $courseContent->course_content) {
              if (is_string($courseContent->course_content)) {
                $decoded = json_decode($courseContent->course_content, true);
                $courseContentData = is_array($decoded) ? $decoded : [];
              } elseif (is_array($courseContent->course_content)) {
                $courseContentData = $courseContent->course_content;
              }

              // Filter out empty elements
              $courseContentData = array_filter($courseContentData, function($item) {
                if (is_array($item)) {
                  return !empty($item['title'] ?? '') || !empty($item['name'] ?? '');
                }
                return !empty(trim($item ?? ''));
              });
            }
          } catch (Exception $e) {
            $courseContentData = [];
          }

          $wrapperClasses = [
            'text-wrapper-15', 'text-wrapper-16', 'text-wrapper-17', 'text-wrapper-18', 'text-wrapper-19',
            'text-wrapper-20', 'text-wrapper-21', 'text-wrapper-22', 'text-wrapper-23', 'text-wrapper-24', 'text-wrapper-25'
          ];
          // Precompute intro lines for each section
          $introLines = [];
          @endphp

          @if(count($courseContentData) > 0)
            @foreach($courseContentData as $index => $item)
              @if($index < 11)
                {{-- Header text-wrapper --}}
                <div class="{{ $wrapperClasses[$index] ?? 'text-wrapper-15' }}">
                  {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} {{ is_array($item) ? ($item['title'] ?? $item['name'] ?? 'Section ' . ($index + 1)) : $item }}
                </div>
                
                {{-- Subcontent directly under this header --}}
                @php
                  $topics = [];
                  if (is_array($item) && !empty($item['topics'] ?? null) && is_array($item['topics'])) {
                    $topics = array_filter(array_map(fn($t) => is_string($t) ? trim($t) : '', $item['topics']));
                  }
                  $introText = !empty($topics)
                    ? implode(' >> ', $topics)
                    : (is_array($item) && !empty($item['content'] ?? '')
                        ? $item['content']
                        : 'Introduction >> Layers In Web >> Application >> Tags & Attribute >> Programming >> Audio >> Video >> Graphics');
                @endphp
                
                <p class="introduction-layers section-intro-{{ $index }}" 
                   style="top: {{ 261 + ($index * 83) }}px; {{ $index === 0 ? '' : 'display:none;' }}">
                  {{ $introText }}
              </p>
            @endif
            @endforeach
          @else
            {{-- Fallback to static content if no dynamic data --}}
            <div class="text-wrapper-15">01 HTML</div>
            <div class="text-wrapper-16">02 CSS</div>
            <div class="text-wrapper-17">03 Bootstrap</div>
            <div class="text-wrapper-18">04 Javascript</div>
            <div class="text-wrapper-19">05 DOM</div>
            <div class="text-wrapper-20">06 Angular JS</div>
            <div class="text-wrapper-21">07 Environment</div>
            <div class="text-wrapper-22">08 MVC Architecture</div>
            <div class="text-wrapper-23">09 Directives</div>
            <div class="text-wrapper-24">10 Modules</div>
            <div class="text-wrapper-25">11 Dependency Injection</div>
            <p class="introduction-layers">
              Introduction &gt;&gt; Layers In Web &gt;&gt; Application &gt;&gt; Tags &amp; Attribute &gt;&gt; Programming
              &gt;&gt; Audio &gt;&gt;&nbsp;&nbsp;Video &gt;&gt; Graphics
            </p>
          @endif
          <img class="vector-6" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-28.svg" />
          <img class="vector-7" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-28.svg" />
          <img class="vector-8" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-28.svg" />
          <img class="vector-9" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-28.svg" />
          <img class="vector-10" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-28.svg" />
          <img class="vector-11" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-28.svg" />
          <img class="vector-12" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-28.svg" />
          <img class="vector-13" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-28.svg" />
          <img class="vector-14" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-28.svg" />
          <img class="vector-15" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-28.svg" />
          <div class="frame">
            
            <img class="vector-16" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-60.svg" />
          </div>
          <div class="vector-wrapper">
            <img class="vector-17" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-56.svg" />
          </div>
          <div class="img-wrapper">
            <img class="vector-17" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-56.svg" />
          </div>
          <div class="frame-2">
            <img class="vector-17" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-56.svg" />
          </div>
          <div class="frame-3">
            <img class="vector-17" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-56.svg" />
          </div>
          <div class="frame-4">
            <img class="vector-17" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-56.svg" />
          </div>
          <div class="frame-5">
            <img class="vector-17" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-56.svg" />
          </div>
          <div class="frame-6">
            <img class="vector-17" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-56.svg" />
          </div>
          <div class="frame-7">
            <img class="vector-17" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-56.svg" />
          </div>
          <div class="frame-8">
            <img class="vector-17" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-56.svg" />
          </div>
          <div class="frame-9">
            <img class="vector-17" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-56.svg" />
          </div>
        </div>
        <div class="text-wrapper-26">About The Course</div>
        <div class="overlap-9">
          <div class="text-wrapper-27">{{ isset($courseContent) && $courseContent->course ? $courseContent->course->title : 'Angular JS' }} Projects</div>
          <img class="vector-18" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-38.svg" />
        </div>
        <div class="overlap-10">
          <div class="text-wrapper-27">Tools &amp; Platforms</div>
          <img class="vector-18" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-38.svg" />
        </div>
        <p class="angular-JS-is-a">
          @if(isset($courseContent) && $courseContent->about_the_course)
            {!! nl2br(e($courseContent->about_the_course)) !!}
          @elseif(isset($courseContent) && $courseContent->course && $courseContent->course->description)
            {{ $courseContent->course->description }}
          @else
            Angular JS is a JavaScript-based open-source<br />front-end web framework for developing single-page<br />applications.
            It was maintained mainly by Google and<br />a community of individuals and corporations.
          @endif
        </p>
        <div class="text-wrapper-28">Objectives</div>
        <div class="flexcontainer-2">
          @if(isset($courseContent) && $courseContent->objectives)
            @php
            $objectives = is_string($courseContent->objectives) ?
            explode("\n", $courseContent->objectives) :
            (is_array($courseContent->objectives) ? $courseContent->objectives : []);

            // Filter out empty objectives
            $objectives = array_filter($objectives, function($objective) {
              return !empty(trim($objective ?? ''));
            });
            @endphp

            @foreach($objectives as $objective)
              @if(trim($objective ?? ''))
                <p class="span-wrapper">
                  <span class="text-wrapper-29">{{ trim($objective) }}<br /></span>
                </p>
              @endif
            @endforeach
          @else
            {{-- Fallback to static objectives if no dynamic data --}}
            <p class="span-wrapper">
              <span class="text-wrapper-29">Utilizing AngularJS formats adequately<br /></span>
            </p>
            <p class="span-wrapper">
              <span class="text-wrapper-29"
                >Questioning and adjusting information in various databases and getting to be plainly gifted with the
                API<br
              /></span>
            </p>
            <p class="span-wrapper">
              <span class="text-wrapper-29">Quickly making perplexing structures<br /></span>
            </p>
            <p class="span-wrapper">
              <span class="text-wrapper-29">Understanding two-way (proportional) information authoritative<br /></span>
            </p>
            <p class="span-wrapper">
              <span class="text-wrapper-29">Presenting route usefulness in web applications<br /></span>
            </p>
            <p class="span-wrapper">
              <span class="text-wrapper-29">Overseeing conditions with Injection frameworks<br /></span>
            </p>
            <p class="span-wrapper">
              <span class="text-wrapper-29">Securing web applications from dangers and pernicious clients<br /></span>
            </p>
            <p class="span-wrapper">
              <span class="text-wrapper-29">Building different AngularJS orders<br /></span>
            </p>
            <p class="span-wrapper">
              <span class="text-wrapper-29"
                >Organizing the web application utilizing the vigorous index structure<br
              /></span>
            </p>
            <p class="span-wrapper">
              <span class="text-wrapper-29">Organizing, composing, and ultimately sending the application</span>
            </p>
          @endif
        </div>
        <div class="group-wrapper">
          <div class="group-5">
            <img class="vector-19" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-25.svg" />
          </div>
        </div>
        <div class="overlap-11">
          <div class="group-6">
            <img class="vector-19" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-25.svg" />
          </div>
          <div class="group-6">
            <img class="vector-19" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-25.svg" />
          </div>
          <div class="group-6">
            <img class="vector-19" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-25.svg" />
          </div>
        </div>
        <div class="group-7">
          <img class="vector-19" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-25.svg" />
        </div>
        <div class="group-8">
          <img class="vector-19" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-25.svg" />
        </div>
        <div class="group-9">
          <img class="vector-19" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-25.svg" />
        </div>
        <div class="group-10">
          <img class="vector-19" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-25.svg" />
        </div>
        <div class="group-11">
          <img class="vector-19" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-25.svg" />
        </div>
        <div class="group-12">
          <img class="vector-19" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-25.svg" />
        </div>
        <div class="group-13">
          <img class="vector-19" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-25.svg" />
        </div>
        <div class="group-14">
          <img class="vector-19" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-25.svg" />
        </div>
        @if(isset($courseContent) && $courseContent->projects)
          @php
          $projects = [];
          try {
              if (is_string($courseContent->projects)) {
                  $decoded = json_decode($courseContent->projects, true);
                  $projects = is_array($decoded) ? $decoded : [];
              } elseif (is_array($courseContent->projects)) {
                  $projects = $courseContent->projects;
              }
              
              // Filter out empty projects
              $projects = array_filter($projects, function($project) {
                  if (is_array($project)) {
                      return !empty($project['title'] ?? '') || !empty($project['name'] ?? '');
                  }
                  return !empty(trim($project ?? ''));
              });
          } catch (Exception $e) {
              $projects = [];
          }

          $overlapClasses = [
            'overlap-12', 'overlap-13', 'overlap-15', 'overlap-17', 
            'overlap-19', 'overlap-21', 'overlap-23', 'overlap-25'
          ];
          $titleClasses = [
            'text-wrapper-30', 'text-wrapper-30', 'text-wrapper-31', 'text-wrapper-32',
            'text-wrapper-33', 'text-wrapper-33', 'NGRX-libraries', 'data-binding-in'
          ];
          $frameClasses = [
            'frame-wrapper', 'overlap-14', 'overlap-16', 'overlap-18',
            'overlap-20', 'overlap-22', 'overlap-24', 'overlap-26'
          ];
          $frameTypes = [
            'frame-10', 'frame-10', 'frame-10', 'frame-10',
            'frame-11', 'frame-12', 'frame-11', 'frame-11'
          ];
          @endphp

          @foreach($projects as $index => $project)
            @if($index < 8)
              <div class="{{ $overlapClasses[$index] ?? 'overlap-12' }}">
                @if($index == 0)
                  <div class="{{ $titleClasses[$index] ?? 'text-wrapper-30' }}">{{ is_array($project) ? ($project['title'] ?? $project['name'] ?? 'Project ' . ($index + 1)) : $project }}</div>
                  <div class="{{ $frameClasses[$index] ?? 'frame-wrapper' }}">
                    <div class="{{ $frameTypes[$index] ?? 'frame-10' }}">
                      <div class="group-15">
                        <img class="vector-20" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-5.svg" />
                      </div>
                    </div>
                  </div>
                  @if(is_array($project) && !empty($project['description'] ?? ''))
                    <p class="p">{{ $project['description'] }}</p>
                  @else
                    <p class="p">{{ is_array($project) ? ($project['title'] ?? $project['name'] ?? 'Project ' . ($index + 1)) : $project }} - Comprehensive learning module.</p>
                  @endif
                @elseif($index == 3)
                  <p class="{{ $titleClasses[$index] ?? 'text-wrapper-32' }}">{{ is_array($project) ? ($project['title'] ?? $project['name'] ?? 'Project ' . ($index + 1)) : $project }}</p>
                  <div class="{{ $frameClasses[$index] ?? 'overlap-18' }}">
                    <div class="{{ $frameTypes[$index] ?? 'frame-10' }}">
                      <div class="group-15">
                        <img class="vector-20" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-5.svg" />
                      </div>
                    </div>
                  </div>
                @elseif($index == 5)
                  <div class="{{ $titleClasses[$index] ?? 'text-wrapper-33' }}">{{ is_array($project) ? ($project['title'] ?? $project['name'] ?? 'Project ' . ($index + 1)) : $project }}</div>
                  <div class="{{ $frameClasses[$index] ?? 'overlap-22' }}">
                    <img class="frame-12" src="https://c.animaapp.com/mdikpksysscSQZ/img/frame.png" />
                  </div>
                @elseif($index == 6)
                  <div class="{{ $titleClasses[$index] ?? 'NGRX-libraries' }}">{{ is_array($project) ? ($project['title'] ?? $project['name'] ?? 'Project ' . ($index + 1)) : $project }}</div>
                  <div class="{{ $frameClasses[$index] ?? 'overlap-24' }}">
                    <div class="{{ $frameTypes[$index] ?? 'frame-11' }}">
                      <div class="group-15">
                        <img class="vector-20" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-5.svg" />
                      </div>
                    </div>
                  </div>
                @elseif($index == 7)
                  <div class="{{ $titleClasses[$index] ?? 'data-binding-in' }}">{{ is_array($project) ? ($project['title'] ?? $project['name'] ?? 'Project ' . ($index + 1)) : $project }}</div>
                  <div class="{{ $frameClasses[$index] ?? 'overlap-26' }}">
                    <div class="{{ $frameTypes[$index] ?? 'frame-11' }}">
                      <div class="group-15">
                        <img class="vector-20" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-5.svg" />
                      </div>
                    </div>
                  </div>
                @else
                  <div class="{{ $titleClasses[$index] ?? 'text-wrapper-30' }}">{{ is_array($project) ? ($project['title'] ?? $project['name'] ?? 'Project ' . ($index + 1)) : $project }}</div>
                  <div class="{{ $frameClasses[$index] ?? 'overlap-14' }}">
                    <div class="{{ $frameTypes[$index] ?? 'frame-10' }}">
                      <div class="group-15">
                        <img class="vector-20" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-5.svg" />
                      </div>
                    </div>
                  </div>
                @endif
              </div>
            @endif
          @endforeach
        @else
          {{-- Fallback to static projects if no dynamic data --}}
          <div class="overlap-12">
            <div class="text-wrapper-30">Angular Hello<br />World Project</div>
            <div class="frame-wrapper">
              <div class="frame-10">
                <div class="group-15">
                  <img class="vector-20" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-5.svg" />
                </div>
              </div>
            </div>
            <p class="p">
              Hello, World offers a tremendous opportunity to hone your skills if you are just starting with Angular and
              Typescript.
            </p>
          </div>
          <div class="overlap-13">
            <div class="text-wrapper-30">Angular Bare Bones project</div>
            <div class="overlap-14">
              <div class="frame-10">
                <div class="group-15">
                  <img class="vector-20" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-5.svg" />
                </div>
              </div>
            </div>
          </div>
          <div class="overlap-15">
            <div class="text-wrapper-31">Data Binding In Forms</div>
            <div class="overlap-16">
              <div class="frame-10">
                <div class="group-15">
                  <img class="vector-20" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-5.svg" />
                </div>
              </div>
            </div>
          </div>
          <div class="overlap-17">
            <p class="text-wrapper-32">Angular Projects On Local Storage</p>
            <div class="overlap-18">
              <div class="frame-10">
                <div class="group-15">
                  <img class="vector-20" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-5.svg" />
                </div>
              </div>
            </div>
          </div>
          <div class="overlap-19">
            <div class="text-wrapper-33">Admin Panel Framework</div>
            <div class="overlap-20">
              <div class="frame-11">
                <div class="group-15">
                  <img class="vector-20" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-5.svg" />
                </div>
              </div>
            </div>
          </div>
          <div class="overlap-21">
            <div class="text-wrapper-33">AngularJS In Patterns</div>
            <div class="overlap-22">
              <img class="frame-12" src="https://c.animaapp.com/mdikpksysscSQZ/img/frame.png" />
            </div>
          </div>
          <div class="overlap-23">
            <div class="NGRX-libraries">NGRX<br />Libraries</div>
            <div class="overlap-24">
              <div class="frame-11">
                <div class="group-15">
                  <img class="vector-20" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-5.svg" />
                </div>
              </div>
            </div>
          </div>
          <div class="overlap-25">
            <div class="data-binding-in">Data Binding<br />In Forms</div>
            <div class="overlap-26">
              <div class="frame-11">
                <div class="group-15">
                  <img class="vector-20" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-5.svg" />
                </div>
              </div>
            </div>
          </div>
        @endif
        <div class="overlap-27">
          <div class="overlap-28">
            <img class="vector-21" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-7.svg" />
            <div class="modul"><div class="element-modul">Demo</div></div>
            <div class="rectangle-4"></div>
          </div>
          <div class="overlap-29">
            <div class="element-modul-wrapper"><div class="element-modul">Enroll Now</div></div>
            <img class="vector-22" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-3.svg" />
            <div class="rectangle-4"></div>
          </div>
          <div class="overlap-30">
            <div class="rectangle-5"></div>
            <img class="vector-23" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-4.svg" />
            <div class="modul-2"><div class="element-modul-2">Download Curriculam</div></div>
          </div>
          <p class="wanna-check-more">Wanna check more<br />about the course?</p>
        </div>
        @if(isset($courseContent) && ($courseContent->tools || $courseContent->platforms))
          @php
          $tools = [];
          try {
              if($courseContent->tools) {
                  $toolsData = is_array($courseContent->tools) ? $courseContent->tools : [$courseContent->tools];
                  $tools = array_merge($tools, array_filter($toolsData, function($tool) {
                      return !empty(trim($tool ?? ''));
                  }));
              }
              if($courseContent->platforms) {
                  $platformsData = is_array($courseContent->platforms) ? $courseContent->platforms : [$courseContent->platforms];
                  $tools = array_merge($tools, array_filter($platformsData, function($platform) {
                      return !empty(trim($platform ?? ''));
                  }));
              }
          } catch (Exception $e) {
              $tools = [];
          }

          $toolOverlapClasses = [
            'overlap-31', 'overlap-32', 'overlap-33', 'overlap-34', 'overlap-35', 'overlap-36'
          ];
          @endphp

          @if(count($tools) > 0)
            @foreach(array_slice($tools, 0, 6) as $index => $tool)
              <div class="{{ $toolOverlapClasses[$index] ?? 'overlap-31' }}">
                @if($index == 0)
                  @if(is_array($tool) && !empty($tool['image'] ?? ''))
                    <img class="frame-13" src="{{ asset('storage/' . $tool['image']) }}" />
                  @else
                    <img class="frame-13" src="https://c.animaapp.com/mdikpksysscSQZ/img/frame-1.svg" />
                  @endif
                @elseif($index == 1)
                  @if(is_array($tool) && !empty($tool['image'] ?? ''))
                    <img class="group-16" src="{{ asset('storage/' . $tool['image']) }}" />
                  @else
                    <img class="group-16" src="https://c.animaapp.com/mdikpksysscSQZ/img/group-1.png" />
                  @endif
                @elseif($index == 2)
                  @if(is_array($tool) && !empty($tool['image'] ?? ''))
                    <img class="group-17" src="{{ asset('storage/' . $tool['image']) }}" />
                  @else
                    <img class="group-17" src="https://c.animaapp.com/mdikpksysscSQZ/img/group.png" />
                  @endif
                @elseif($index == 3)
                  @if(is_array($tool) && !empty($tool['image'] ?? ''))
                    <img class="vector-24" src="{{ asset('storage/' . $tool['image']) }}" />
                  @else
                    <img class="vector-24" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-14.svg" />
                    <img class="vector-25" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-41.svg" />
                    <img class="vector-26" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-15.svg" />
                    <img class="vector-27" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-22.svg" />
                    <img class="vector-28" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-42.svg" />
                  @endif
                @elseif($index == 4)
                  @if(is_array($tool) && !empty($tool['image'] ?? ''))
                    <div class="group-18">
                      <img class="vector-29" src="{{ asset('storage/' . $tool['image']) }}" />
                    </div>
                  @else
                    <div class="group-18">
                      <img class="vector-29" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-18.svg" />
                    </div>
                  @endif
                @elseif($index == 5)
                  @if(is_array($tool) && !empty($tool['image'] ?? ''))
                    <img class="vector-30" src="{{ asset('storage/' . $tool['image']) }}" />
                  @else
                    <img class="vector-30" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-2.svg" />
                    <img class="vector-31" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-74.svg" />
                  @endif
                @endif
              </div>
            @endforeach
          @else
            {{-- Fallback to static tools if no dynamic data --}}
            <div class="overlap-31">
              <img class="frame-13" src="https://c.animaapp.com/mdikpksysscSQZ/img/frame-1.svg" />
            </div>
            <div class="overlap-32">
              <img class="group-16" src="https://c.animaapp.com/mdikpksysscSQZ/img/group-1.png" />
            </div>
            <div class="overlap-33"><img class="group-17" src="https://c.animaapp.com/mdikpksysscSQZ/img/group.png" /></div>
            <div class="overlap-34">
              <img class="vector-24" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-14.svg" />
              <img class="vector-25" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-41.svg" />
              <img class="vector-26" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-15.svg" />
              <img class="vector-27" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-22.svg" />
              <img class="vector-28" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-42.svg" />
            </div>
            <div class="overlap-35">
              <div class="group-18">
                <img class="vector-29" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-18.svg" />
              </div>
            </div>
            <div class="overlap-36">
              <img class="vector-30" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-2.svg" />
              <img class="vector-31" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-74.svg" />
            </div>
          @endif
        @else
          {{-- Fallback to static tools if no tools/platforms data exists --}}
          <div class="overlap-31">
            <img class="frame-13" src="https://c.animaapp.com/mdikpksysscSQZ/img/frame-1.svg" />
          </div>
          <div class="overlap-32">
            <img class="group-16" src="https://c.animaapp.com/mdikpksysscSQZ/img/group-1.png" />
          </div>
          <div class="overlap-33"><img class="group-17" src="https://c.animaapp.com/mdikpksysscSQZ/img/group.png" /></div>
          <div class="overlap-34">
            <img class="vector-24" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-14.svg" />
            <img class="vector-25" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-41.svg" />
            <img class="vector-26" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-15.svg" />
            <img class="vector-27" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-22.svg" />
            <img class="vector-28" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-42.svg" />
          </div>
          <div class="overlap-35">
            <div class="group-18">
              <img class="vector-29" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-18.svg" />
            </div>
          </div>
          <div class="overlap-36">
            <img class="vector-30" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-2.svg" />
            <img class="vector-31" src="https://c.animaapp.com/mdikpksysscSQZ/img/vector-74.svg" />
          </div>
        @endif
      </div>
    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Accordion init');
    const headerSelectors = ['.text-wrapper-15','.text-wrapper-16','.text-wrapper-17','.text-wrapper-18','.text-wrapper-19','.text-wrapper-20','.text-wrapper-21','.text-wrapper-22','.text-wrapper-23','.text-wrapper-24','.text-wrapper-25'];
    const arrowSelectors  = ['.frame','.vector-wrapper','.img-wrapper','.frame-2','.frame-3','.frame-4','.frame-5','.frame-6','.frame-7','.frame-8','.frame-9'];
    const lineSelectors   = ['.vector-6','.vector-7','.vector-8','.vector-9','.vector-10','.vector-11','.vector-12','.vector-13','.vector-14','.vector-15'];
    const headers = headerSelectors.map(sel => document.querySelector(sel));
    const arrows  = arrowSelectors.map(sel => document.querySelector(sel));
    const lines   = lineSelectors.map(sel => document.querySelector(sel));
    const contents= headerSelectors.map((_,i)=>document.querySelector(`.section-intro-${i}`));
    const getTop = el => el ? parseInt(window.getComputedStyle(el).top || '0', 10) || 0 : 0;
    const baseHeaderTops = headers.map(getTop);
    const baseArrowTops  = arrows.map(getTop);
    const baseLineTops   = lines.map(getTop);
    let openIndex = -1;
    function resetPositions(){
        headers.forEach((el,i)=>{ if(el){ el.style.top = baseHeaderTops[i]+'px'; }});
        arrows.forEach((el,i)=>{ if(el){ el.style.top = baseArrowTops[i]+'px'; }});
        lines.forEach((el,i)=>{ if(el){ el.style.top = baseLineTops[i]+'px'; }});
    }
    function hideAll(){
        contents.forEach(c => { if(c){ c.style.display='none'; }});
    }
    function openSection(i){
        if(i<0 || i>=headers.length) return;
        resetPositions();
        hideAll();
        const header = headers[i];
        const content = contents[i];
        if(!header || !content) return;
        // Place content directly under the header
        const gap = 12;
        const contentTop = baseHeaderTops[i] + header.offsetHeight + gap;
        content.style.top = contentTop + 'px';
        content.style.display = 'block';
        const offset = content.offsetHeight + gap + 8; // push following items
        for(let k=i+1;k<headers.length;k++){
            if(headers[k]) headers[k].style.top = (baseHeaderTops[k] + offset) + 'px';
            if(arrows[k])  arrows[k].style.top  = (baseArrowTops[k]  + offset) + 'px';
        }
        for(let j=i;j<lines.length;j++){
            if(lines[j]) lines[j].style.top = (baseLineTops[j] + offset) + 'px';
        }
        openIndex = i;
    }
    function toggle(i){
        if(openIndex === i){
            hideAll();
            resetPositions();
            openIndex = -1;
        }else{
            openSection(i);
        }
    }
    headerSelectors.forEach((sel,i)=>{
        const el = headers[i];
        if(el){ el.style.cursor='pointer'; el.addEventListener('click', e=>{ e.preventDefault(); toggle(i);}); }
        const arrow = arrows[i];
        if(arrow){ arrow.style.cursor='pointer'; arrow.addEventListener('click', e=>{ e.preventDefault(); toggle(i);}); }
    });
    // If first intro is visible by default, normalize positions
    const first = contents[0];
    if(first && getComputedStyle(first).display !== 'none'){
        openSection(0);
    }
});
</script>
@endpush