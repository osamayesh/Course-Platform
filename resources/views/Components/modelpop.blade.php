<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Angular JS Modal</title>
  <style>
    /* Background Overlay */
    .modal-overlay {
      position: fixed;
      inset: 0;
      background-color: rgba(0, 0, 0, 0.6);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 999;
    }
    .phone-field select {
  background-color: #f9f9f9;
  border: none;
  outline: none;
  font-size: 14px;
}


    /* Modal Box */
    .modal {
      background-color: white;
      border-radius: 12px;
      width: 400px;
      max-width: 90%;
      overflow: hidden;
      font-family: 'Poppins', sans-serif;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
      position: relative;
    }

    /* Header */
    .modal-header {
      background-color: #003F7D;
      padding: 24px 20px;
      display: flex;
      align-items: center;
      gap: 12px;
      position: relative;
    }

    .modal-header img {
      width: 48px;
      height: 48px;
    }

    .modal-header h2 {
      color: white;
      font-size: 22px;
      font-weight: 600;
      margin: 0;
    }

    .close-btn {
      position: absolute;
      top: 16px;
      right: 20px;
      font-size: 20px;
      color: white;
      background: none;
      border: none;
      cursor: pointer;
    }

    /* Modal Body */
    .modal-body {
      padding: 24px;
    }

    .modal-body label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #003F7D;
      font-size: 14px;
    }

    .modal-body input {
      width: 100%;
      padding: 10px 14px;
      margin-bottom: 16px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
    }

    .phone-field {
      display: flex;
      align-items: center;
      border: 1px solid #ccc;
      border-radius: 8px;
      overflow: hidden;
      margin-bottom: 16px;
    }

    .phone-field span {
      background-color: #f9f9f9;
      padding: 10px 12px;
      font-size: 14px;
      color: #777;
      border-right: 1px solid #ccc;
    }

    .phone-field input {
      border: none;
      padding: 10px;
      flex: 1;
    }

    .privacy {
      display: flex;
      align-items: flex-start;
      font-size: 12px;
      color: #888;
      margin-bottom: 20px;
    }

    .privacy input {
      margin-right: 8px;
      margin-top: 3px;
    }

    .privacy a {
      color: #f98149;
      text-decoration: underline;
    }

    .submit-btn {
      display: block;
      width: 100%;
      background-color: #FF8800;
      color: white;
      font-weight: 600;
      font-size: 14px;
      padding: 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .submit-btn:hover {
      background-color: #e07000;
    }
  </style>
</head>
<body>



<!-- Modal -->
<div id="popupModal" class="modal-overlay">
  <div class="modal">
    <!-- Header -->
    <div class="modal-header">
      <img src="https://c.animaapp.com/mdhd95utGrwEwa/img/image-43.png" alt="EZY Skills Logo" />
      <div>
        <h2 id="planTitle">College Program</h2>
        <div style="color: white; font-size: 16px;" id="planPrice"></div>
      </div>
      <button class="close-btn" onclick="toggleModal(null, null, null)">&times;</button>
    </div>

    <!-- Body -->
    <div class="modal-body">
      <form id="downloadForm" onsubmit="return handleFormSubmit(event)">
        <!-- Hidden fields for plan data -->
        <input type="hidden" id="planTier" name="plan_tier" value="college" />
        <input type="hidden" id="planTypeField" name="plan_type" value="College Program" />
        
        <label for="name">Your name*</label>
        <input type="text" id="name" name="name" placeholder="Enter your name" required />

        <label for="email">Email*</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required />

        <label for="countryCode">Mobile Number*</label>
        <div class="phone-field">
          <select id="countryCode" name="countryCode" style="border: none; width: 130px; padding: 7px; font-size: 14px; background: #f9f9f9;">
            <option value="+91">🇮🇳 India (+91)</option>
            <option value="+962">🇯🇴 Jordan (+962)</option>
            <option value="+1">🇺🇸 United States (+1)</option>
            <option value="+44">🇬🇧 United Kingdom (+44)</option>
            <option value="+971">🇦🇪 UAE (+971)</option>
            <option value="+20">🇪🇬 Egypt (+20)</option>
            <option value="+966">🇸🇦 Saudi Arabia (+966)</option>
            <!-- Add more countries as needed -->
          </select>
          <input type="tel" id="phone" name="phone" placeholder="Enter your number" required pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number" />
        </div>

        <div class="privacy">
          <input type="checkbox" id="privacy" name="privacy" required />
          <label for="privacy">
            By providing your contact details, you agree to our <a href="#">Privacy Policy</a>.
          </label>
        </div>

        <button type="submit" class="submit-btn">Download Now</button>
      </form>
    </div>
  </div>
</div>

<!-- Success Modal -->
<div id="successModal" class="modal-overlay">
  <div class="modal">
    <!-- Header -->
    <div class="modal-header" style="justify-content: center;">
      <!-- Success Icon -->
      <div style="background-color: #28a745; border-radius: 50%; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
        <svg width="30" height="30" fill="white" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
        </svg>
      </div>
    </div>

    <!-- Body -->
    <div class="modal-body" style="text-align: center;">
      <h3 style="color: #003F7D; font-size: 18px; font-weight: 600; margin-bottom: 16px;">Plan Selected Successfully!</h3>
      <p style="color: #666; font-size: 14px; margin-bottom: 24px; line-height: 1.5;">
        You have successfully selected your plan. You can now access courses available for your plan.
      </p>
      <p style="color: #003F7D; font-weight: 600; font-size: 16px; margin-bottom: 16px;" id="successPlanName"></p>
      <button onclick="closeSuccessModal()" class="submit-btn" style="background-color: #FF8800;">
        OK
      </button>
    </div>
  </div>
</div>

<!-- Script -->
<script>
  function toggleModal(planTier, planName, planPrice) {
    const modal = document.getElementById('popupModal');
    
    // Update modal title based on plan
    if (planName) {
      document.getElementById('planTitle').textContent = planName;
      document.getElementById('planPrice').textContent = planPrice || '';
      
      // Store plan tier in hidden field
      document.getElementById('planTier').value = planTier || 'college';
      document.getElementById('planTypeField').value = planName || 'College Program';
    }
    
    modal.style.display = modal.style.display === 'flex' ? 'none' : 'flex';
  }

  function handleFormSubmit(event) {
    event.preventDefault();
    
    // Get form data
    const form = document.getElementById('downloadForm');
    const name = form.name.value.trim();
    const email = form.email.value.trim();
    const phone = form.phone.value.trim();
    const privacy = form.privacy.checked;

    // Basic validation
    if (!name || !email || !phone || !privacy) {
      alert('Please fill in all required fields and agree to the privacy policy.');
      return false;
    }

    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      alert('Please enter a valid email address.');
      return false;
    }

    // Phone validation (10 digits)
    const phoneRegex = /^[0-9]{10}$/;
    if (!phoneRegex.test(phone)) {
      alert('Please enter a valid 10-digit phone number.');
      return false;
    }

    // Prepare form data for submission
    const formData = new FormData();
    formData.append('name', name);
    formData.append('email', email);
    formData.append('country_code', form.countryCode.value);
    formData.append('phone', phone);
    formData.append('plan_type', form.plan_type.value);
    formData.append('plan_tier', form.plan_tier.value);

    // Add CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (csrfToken) {
      formData.append('_token', csrfToken.getAttribute('content'));
    }

    // Submit to backend
    fetch('/select-plan', {
      method: 'POST',
      body: formData,
      headers: {
        'Accept': 'application/json',
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Close the main modal
        document.getElementById('popupModal').style.display = 'none';
        
        // Set plan name in success message
        document.getElementById('successPlanName').textContent = form.plan_type.value;
        
        // Show success modal
        document.getElementById('successModal').style.display = 'flex';

        // Reset form
        form.reset();
        
        // Redirect to courses page after a short delay
        setTimeout(function() {
          window.location.href = '/courses';
        }, 3000);
      } else {
        alert('There was an error processing your request. Please try again.');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('There was an error processing your request. Please try again.');
    });

    return false;
  }

  function closeSuccessModal() {
    document.getElementById('successModal').style.display = 'none';
  }

  // Close modals when clicking outside
  document.addEventListener('click', function(event) {
    const popupModal = document.getElementById('popupModal');
    const successModal = document.getElementById('successModal');
    
    if (event.target === popupModal) {
      popupModal.style.display = 'none';
    }
    
    if (event.target === successModal) {
      successModal.style.display = 'none';
    }
  });
</script>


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

</body>
</html>
