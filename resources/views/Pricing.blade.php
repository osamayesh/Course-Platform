
@extends('layouts.app')

@section('title', 'Pricing - EZY Skills')

@push('styles')
    <link rel="stylesheet" href="globals.css" />
    <link rel="stylesheet" href="style.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,700,600" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pricing.css') }}">
    
    <style>
    /* Make Choose Plan buttons clickable */
    .text-wrapper-8, .text-wrapper-19, .text-wrapper-20 {
        cursor: pointer !important;
        z-index: 10 !important;
        user-select: none;
        transition: all 0.3s ease;
    }
    
    .text-wrapper-8:hover, .text-wrapper-19:hover, .text-wrapper-20:hover {
        color: #ff6b1a !important;
        transform: scale(1.05);
    }
    
    /* Ensure rectangles behind don't block clicks */
    .rectangle-5, .rectangle-12, .rectangle-13 {
        pointer-events: none;
        z-index: 1;
    }
    </style>
@endpush
@section('content')
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-opacity duration-300" id="successMessage">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-opacity duration-300" id="errorMessage">
            {{ session('error') }}
        </div>
    @endif

    <div class="pricing">
      <div class="div">
        <div class="overlap">
          <img class="rectangle" src="{{ asset('images/Rectangle 852 b.png') }}" />
          <img class="wave" src="{{ asset('images/wave.png') }}" />
          <div class="group">
            
            
            
            <!-- Auth dropdown moved inside group div -->
            <div class="flex items-center space-x-4 relative mt-4 mr-4 justify-end">
                @if(Auth::check())
                    <div x-data="{ open: false }" class="relative">
                        <button 
                            @click="open = !open" 
                            class="bg-orange-500 text-white px-4 py-2 text-sm font-medium rounded-md hover:bg-orange-600 transition-colors"
                        >
                            {{ auth()->user()->name }}
                        </button>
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
                <a href="/login" style="text-decoration: none; color: inherit; margin-right: 8px;">
  <div class="div-wrapper">
    <div class="text-wrapper-2">Log in</div>
  </div>
</a>

<a href="/createaccount" style="text-decoration: none; color: inherit;">
  <div class="overlap-group">
    <div class="text-wrapper">Create Account</div>
  </div>
</a>         @endif
            </div>
          </div>
          <div class="overlap-wrapper">
          </div>
          <img class="image" src="{{ asset('images/image 1.png') }}" />
          <img class="img" src="{{ asset('images/group-2147  1.png') }}" />
          <p class="our-pricing"><span class="span">Our </span> <span class="text-wrapper-3">Pricing</span></p>
          <div class="rectangle-2"></div>
          <img class="rectangle-3" src="{{ asset('images/Rectangle 884.png') }}" />
          <div class="rectangle-4"></div>
          <p class="for-colleges">For Colleges, Universities<br />&amp; Group Of Students</p>
          <div class="text-wrapper-4">College Program</div>
          <div class="text-wrapper-5">+ Tax</div>
          <div class="exclusive-of-GST">(Exclusive of GST &amp;Taxes)</div>
          <div class="text-wrapper-6">₹ 20,000</div>
          <div class="text-wrapper-7">Common Timings</div>
<div onclick="toggleModal('college', 'College Program', '₹20,000')" class="text-wrapper-8 transform transition duration-300 hover:scale-110 hover:text-blue-500 cursor-pointer">
  Choose Plan
</div>          <div class="group-2">
            <img class="vector" src={{ asset('images/Vector-14.svg') }} />
            <img class="vector-2" src={{ asset('images/Vector-6.svg') }} />
            <img class="vector-3" src={{ asset('images/Vector-12.svg') }} />
            <img class="vector-4" src={{ asset('images/Vector-9.svg') }} />
            <img class="vector-5" src={{ asset('images/Vector-14.svg') }} />
          </div>
          <img class="group-3" src="{{ asset('images/Group 2214.png') }}" />
          <div class="rectangle-5"></div>
          <div class="rectangle-6"></div>
          <img class="rectangle-7" src="{{ asset('images/Rectangle 880.png') }}" />
          <div class="rectangle-8"></div>
          <img class="rectangle-9" src="{{ asset('images/Rectangle 884.png') }}" />
          <div class="rectangle-10"></div>
          <div class="rectangle-11"></div>
          <div class="text-wrapper-9">1-1 Individuals</div>
          <div class="text-wrapper-10">1-1 Individuals</div>
          <div class="flexcontainer">
            <p class="text">
              <span class="text-wrapper-11">Complete<br /></span>
            </p>
            <p class="text">
              <span class="text-wrapper-11">Transformation<br /></span>
            </p>
            <p class="text"><span class="text-wrapper-11">Program</span></p>
          </div>
          <div class="flexcontainer-2">
            <p class="span-wrapper">
              <span class="text-wrapper-12">Employee<br /></span>
            </p>
            <p class="span-wrapper"><span class="text-wrapper-12">Program</span></p>
          </div>
          <div class="text-wrapper-13">+ Tax</div>
          <div class="text-wrapper-14">+ Tax</div>
          <div class="exclusive-of-GST-2">(Exclusive of GST &amp;Taxes)</div>
          <div class="exclusive-of-GST-3">(Exclusive of GST &amp;Taxes)</div>
          <div class="text-wrapper-15">₹ 75,000</div>
          <div class="text-wrapper-16">₹ 50,000</div>
          <div class="text-wrapper-17">Flexible Timings</div>
          <div class="text-wrapper-18">Choose Timings</div>
          
          <div onclick="toggleModal('standard', 'Employee Program', '₹50,000')" class="text-wrapper-19 cursor-pointer">Choose Plan</div>
          <div onclick="toggleModal('premium', 'Complete Transformation Program', '₹75,000')" class="text-wrapper-20 cursor-pointer">Choose Plan</div>
          <img class="group-4" src="{{ asset('images/Group 2210.png') }}" />
          <img class="group-5" src="{{ asset('images/Group 2212.png') }}" />
          <div class="rectangle-12"></div>
          <div class="rectangle-13"></div>
          <div class="group-wrapper">
            <div class="group-6">
              <img class="vector-6" src={{ asset('images/Vector-2.svg') }} />
              <div class="vector-wrapper">
                <img class="vector-7" src="https://c.animaapp.com/mdfo3lanuRvGEP/img/vector.svg" />
              </div>
            </div>
          </div>
          <div class="group-7">
            <div class="group-8">
              <img class="vector-8" src="https://c.animaapp.com/mdfo3lanuRvGEP/img/vector-3.svg" />
              <div class="img-wrapper">
                <img class="vector-9" src="https://c.animaapp.com/mdfo3lanuRvGEP/img/vector.svg" />
              </div>
            </div>
          </div>
          <img class="image-2" src="{{ asset('images/image 38.png') }}" />
          <img class="image-3" src="{{ asset('images/image 38.png') }}" />
          <img class="image-4" src="{{ asset('images/image 38.png') }}" />
        </div>
        <div class="overlap-2">
          <img class="group-9" src="{{ asset('images/Group 2180.png') }}" />
          <p class="subscribe-to-our-new">
            Let Us build your career together Be the first person to transform yourself with our unique &amp; world
            class corporate level trainings.
          </p>
          <div class="text-wrapper-21">Subscribe Our Newsletter</div>
          <div class="group-10">
            <div class="overlap-3">
              <div class="location-on">
                <img class="vector-10" src="{{ asset('images/location_on .png') }}" />
                <img class="vector-11" />
              </div>
              <p class="contact-us">
                <span class="text-wrapper-22">Contact </span> <span class="text-wrapper-23">Us</span>
              </p>
              <p class="navakethan-complex">
                Navakethan Complex,<br />6th Floor, 605, 606 A&amp;P<br /> opp,<br />CLock Tower, SD Road,<br />Secunderabad,
                Telangana<br />500003
              </p>
            </div>
            <div class="mail">
              <img class="vector-12" src="{{ asset('images/mail.png') }}" />
              <img class="vector-13" />
            </div>
            <div class="phone">
              <img class="vector-14" src="{{ asset('images/Vector 1.png') }}" />
            </div>
            <div class="overlap-4">
              <div class="text-wrapper-24">info@ezyskills.in</div>
              <div class="element">+91 8428448903<br />+91 9475484959</div>
            </div>
          </div>
          <div class="overlap-group-wrapper">
            <div class="overlap-5">
              <p class="quick-links">
                <span class="text-wrapper-22">Quick</span>
                <span class="text-wrapper-25">&nbsp;</span>
                <span class="text-wrapper-23">Links</span>
              </p>
              <div class="flexcontainer-3">
                <p class="p">
                  <span class="text-wrapper-26">Home<br /></span>
                </p>
                <p class="p">
                  <span class="text-wrapper-26">Our Story<br /></span>
                </p>
                <p class="p">
                  <span class="text-wrapper-26">Best Courses<br /></span>
                </p>
                <p class="p">
                  <span class="text-wrapper-26">Your FAQ’s<br /></span>
                </p>
                <p class="p">
                  <span class="text-wrapper-26">Cancellation &amp; Refunds<br /></span>
                </p>
                <p class="p">
                  <span class="text-wrapper-26">Contact US<br /></span>
                </p>
                <p class="p"><span class="text-wrapper-26"></span></p>
              </div>
            </div>
          </div>
          <div class="form">
            <div class="overlap-6">
              <div class="overlap-7">
                <div class="rectangle-14"></div>
                <div class="submit">
                  <div class="ic-keyboard-arrow-wrapper">
                    <div class="ic-keyboard-arrow">
                      <img class="path" src="{{ asset('images/ic-keyboard-arrow-right-48px.png') }}" />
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
          <img class="element-instagram" src="{{ asset('images/004-instagram.png') }}" />
          <img class="linkedin" src="{{ asset('images/linkedin.png') }}" />
          <img class="union" src="{{ asset('images/union.png') }}" />
        </div>
      </div>
    </div>

     @include('Components.modelpop')

   <script>
        // Auto-hide success/error messages after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const successMessage = document.getElementById('successMessage');
            const errorMessage = document.getElementById('errorMessage');
            
            if (successMessage) {
                setTimeout(() => {
                    successMessage.style.opacity = '0';
                    setTimeout(() => successMessage.remove(), 300);
                }, 5000);
            }
            
            if (errorMessage) {
                setTimeout(() => {
                    errorMessage.style.opacity = '0';
                    setTimeout(() => errorMessage.remove(), 300);
                }, 5000);
            }
        });
   </script>
   
     <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection