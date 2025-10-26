@extends('layouts.app')

@section('title', 'Contact Us - EZY Skills')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/contact.css') }}">
<style>
/* Newsletter form integration */
.newsletter-form {
    position: relative !important;
    max-width: 350px !important;
}

.newsletter-input {
    width: 100% !important;
    height: 50px !important;
    border: 2px solid rgba(255, 255, 255, 0.2) !important;
    border-radius: 25px !important;
    padding: 0 60px 0 20px !important;
    font-family: 'Poppins', sans-serif !important;
    font-size: 14px !important;
    background: rgba(255, 255, 255, 0.1) !important;
    color: white !important;
    outline: none !important;
    transition: border-color 0.3s ease !important;
}

.newsletter-input::placeholder {
    color: rgba(255, 255, 255, 0.7) !important;
}

.newsletter-btn {
    position: absolute !important;
    right: 5px !important;
    top: 60% !important;
    transform: translateY(-50%) !important;
    width: 40px !important;
    height: 40px !important;
    background: #ff8b36 !important;
    border: none !important;
    border-radius: 50% !important;
    cursor: pointer !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: background-color 0.3s ease !important;
}

.newsletter-btn:hover {
    background: #e6743a !important;
}

.newsletter-btn img {
    width: 16px !important;
    height: 16px !important;
}
</style>
@endpush

@section('content')
<div class="contact-page">
  <div class="contact-wrapper">
    <div class="hero-section">
      <img class="hero-bg" src="{{ asset('images/Rectangle 852.png') }}" alt="Hero Background" />
      <img class="wave-bg" src="{{ asset('images/wave.png') }}" alt="Wave Background" />
      
      <!-- Navigation Buttons -->
      <a href="/register" class="create-account-btn">
  <div class="create-account-inner">
    <div class="create-account-text">
      Create Account
    </div>
  </div>
</a>
      
      <a href="/login" class="login-btn">
  <div class="login-inner">
    <div class="login-text">
      Log in
    </div>
  </div>
</a>
      
      <img class="logo" src="{{ asset('images/image 1.png') }}" alt="EZY Skills Logo" />
      <img class="decorative-ellipse" src="{{ asset('images/Ellipse 3.png') }}" alt="Decoration" />
      <img class="decorative-group" src="{{ asset('images/Group 2147.png') }}" alt="Decoration" />
      
      <div class="hero-title">
        Contact Our Team
      </div>
      
      <!-- Contact Form -->
      <div class="form-container">
        <div class="form-card">
          @if(session('success'))
            <div style="position: absolute; top: 50px; left: 154px; right: 154px; background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; border: 1px solid #c3e6cb;">
              {{ session('success') }}
            </div>
          @endif

          <form action="{{ route('contact.submit') }}" method="POST">
            @csrf
            
            <!-- Name Field -->
            <div class="form-field name-field">
              <input type="text" name="name" value="{{ old('name', 'Julia William') }}" required 
                     style="width: 100%; height: 100%; border: none; background: transparent; padding: 0 28px; font-family: 'Poppins', Helvetica; font-weight: 500; font-size: 20px; color: black;" />
              @error('name')
                <span style="position: absolute; top: -25px; left: 0; color: #dc3545; font-size: 14px;">{{ $message }}</span>
              @enderror
            </div>
            <div class="field-label name-label">Your name*</div>
            
            <!-- Phone Field -->
            <div class="form-field phone-field">
              <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="Your phone number" required
                     style="width: 100%; height: 100%; border: none; background: transparent; padding: 0 28px; font-family: 'Poppins', Helvetica; font-weight: 500; font-size: 20px; color: black;" />
              @error('phone')
                <span style="position: absolute; top: -25px; left: 0; color: #dc3545; font-size: 14px;">{{ $message }}</span>
              @enderror
            </div>
            <div class="field-label phone-label">Phone Number*</div>
            
            <!-- Email Field -->
            <div class="form-field email-field">
              <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required
                     style="width: 100%; height: 100%; border: none; background: transparent; padding: 0 28px; font-family: 'Poppins', Helvetica; font-weight: 500; font-size: 20px; color: black;" />
              @error('email')
                <span style="position: absolute; top: -25px; left: 0; color: #dc3545; font-size: 14px;">{{ $message }}</span>
              @enderror
            </div>
            <div class="field-label email-label">Contact email *</div>
            
            <!-- Issue Type Field -->
            <div class="form-field issue-field">
              <select name="issue_type" required 
                      style="width: 100%; height: 100%; border: none; background: white; padding: 0 28px; font-family: 'Poppins', Helvetica; font-weight: 500; font-size: 20px; color: #183b56; appearance: none;">
                <option value="">Select an issue type</option>
                <option value="course_structure" {{ old('issue_type') == 'course_structure' ? 'selected' : '' }}>Course Structure</option>
                <option value="payment_failure" {{ old('issue_type') == 'payment_failure' ? 'selected' : '' }}>Payment Failure</option>
                <option value="technical_support" {{ old('issue_type') == 'technical_support' ? 'selected' : '' }}>Technical Support</option>
                <option value="general_inquiry" {{ old('issue_type') == 'general_inquiry' ? 'selected' : '' }}>General Inquiry</option>
                <option value="other" {{ old('issue_type') == 'other' ? 'selected' : '' }}>Other</option>
              </select>
              <div class="dropdown-arrow">▼</div>
              @error('issue_type')
                <span style="position: absolute; top: -25px; left: 0; color: #dc3545; font-size: 14px;">{{ $message }}</span>
              @enderror
            </div>
            <div class="field-label issue-label">Issue Related to *</div>
            
            <!-- Message Section -->
            <div class="message-section">
              <div class="message-container">
                <div class="message-field">
                  <textarea name="message" required placeholder="Type your message…"
                            style="width: 100%; height: 100%; border: none; background: transparent; padding: 24px 28px; font-family: 'Poppins', Helvetica; font-weight: 500; font-size: 20px; color: black; resize: vertical;">{{ old('message') }}</textarea>
                  @error('message')
                    <span style="position: absolute; bottom: -25px; left: 0; color: #dc3545; font-size: 14px;">{{ $message }}</span>
                  @enderror
                </div>
                
              </div>
              <div class="message-label">Your message*</div>
            </div>
            
            <p class="disclaimer">
              By submitting this form you agree to our terms and conditions and our Privacy Policy which explains how
              we may collect, use and disclose your personal information including to third parties.
            </p>
            
            <button type="submit" class="send-button">
              <div class="send-text">Send</div>
            </button>
          </form>
        </div>
      </div>
      
      <!-- Navigation Menu -->
      <div class="nav-menu nav-home">
        <a href="{{ route('home') }}" style="color: white; text-decoration: none;">
          <span>Home</span>
        </a>
      </div>
      <div class="nav-menu nav-course-selector">
        <a href="{{ route('course-selector') }}" style="color: white; text-decoration: none;">Course Selector</a>
      </div>
      <div class="nav-menu nav-courses">
        <a href="{{ route('courses') }}" style="color: white; text-decoration: none;">Courses</a>
      </div>
      <div class="nav-menu nav-faq">
        <a href="{{ route('faq') }}" style="color: white; text-decoration: none;">FAQ</a>
      </div>
      <div class="nav-menu nav-contact">Contact US</div>
      <div class="nav-menu nav-pricing">
        <a href="{{ route('pricing') }}" style="color: white; text-decoration: none;">Pricing</a>
      </div>
    </div>
    
    <!-- Footer Section -->
    <div class="footer-section" style="background: #003F7D; color: #fff; padding: 60px 0 30px 0;">
      <img class="footer-logo" src="{{ asset('images/Group 2180.png') }}" alt="EZY Skills Logo" style="width: 180px; height: auto; margin-bottom: 20px;" />
      
      <p class="footer-description">
        Let Us build your career together Be the first person to transform yourself with our unique & world
        class corporate level trainings.
      </p>
      
      <div class="newsletter-title">
        Subscribe Our Newsletter
      </div>
      
      <!-- Contact Information -->
      <div class="contact-info">
        <div class="contact-address">
          <div class="contact-icon">
            <img style="position: absolute; width: 18px; height: 27px; top: 3px; left: 6px;" 
                 src="{{ asset('images/location_on .png') }}" alt="Location" />
          </div>
          <p class="contact-title">
            <span class="white">Contact </span><span class="orange">Us</span>
          </p>
          <p class="contact-address-text">
            Navakethan Complex,<br />6th Floor, 605, 606 A&P opp,<br />CLock Tower, SD Road,<br />Secunderabad,
            Telangana<br />500003
          </p>
        </div>
        
        <div class="email-info">
          <div class="email-text">info@ezyskills.in</div>
          <div class="phone-info">+91 8428448903<br />+91 9475484959</div>
        </div>
      </div>
      
      <!-- Quick Links -->
      <div class="quick-links">
        <div class="quick-links-container">
          <p class="quick-links-title">
            <span class="white">Quick</span>
            <span class="light">&nbsp;</span>
            <span class="orange">Links</span>
          </p>
          <div class="links-list">
            <div class="link-item">
              <a href="{{ route('home') }}" style="color: white; text-decoration: none;">Home</a>
            </div>
            <div class="link-item">
              <a href="#" style="color: white; text-decoration: none;">Our Story</a>
            </div>
            <div class="link-item">
              <a href="{{ route('courses') }}" style="color: white; text-decoration: none;">Best Courses</a>
            </div>
            <div class="link-item">
              <a href="{{ route('faq') }}" style="color: white; text-decoration: none;">Your FAQ's</a>
            </div>
            <div class="link-item">
              <a href="#" style="color: white; text-decoration: none;">Cancellation & Refunds</a>
            </div>
            <div class="link-item">
              <a href="{{ route('contact') }}" style="color: white; text-decoration: none;">Contact US</a>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Newsletter Form -->
      <div class="newsletter-section">
        <form class="newsletter-form" action="#" method="POST">
          @csrf
          <input type="email" class="newsletter-input" placeholder="Your email address" required>
          <button type="submit" class="newsletter-btn">
            <img src="{{ asset('images/ic-keyboard-arrow-right-48px.png') }}" alt="Subscribe" />
          </button>
        </form>
      </div>
      
      <!-- Social Media Icons -->
      <div class="social-icons social-facebook"></div>
      <div class="social-icons social-twitter"></div>
      <img class="social-icons social-instagram" 
           src="{{ asset('images/004-instagram.png') }}" alt="Instagram" />
      <img class="social-icons social-linkedin" 
           src="{{ asset('images/linkedin.png') }}" alt="LinkedIn" />
      <img class="social-icons social-youtube" 
           src="{{ asset('images/union.png') }}" alt="YouTube" />
    </div>
    
    <!-- Contact Cards Section -->
    <div class="contact-cards ">
      <div class="email-card">Email us</div>
      <p class="email-description">
        Email us for general queries, including marketing and partnership opportunities.
      </p>
      <div class="email-address">hello@ezyskills.com</div>
      
      <div class="call-card">Call us</div>
      <p class="call-description" >
        Call us to speak to a member of our team. We are always happy to help.
      </p>
      <div class="phone-number">+91 88888 99999</div>
      
      <img class="email-icon" src="{{ asset('images/image 23.png') }}" alt="Email Icon" />
      <img class="phone-icon" src="{{ asset('images/image 24.png') }}" alt="Phone Icon" />
    </div>
  </div>
</div>
@endsection
