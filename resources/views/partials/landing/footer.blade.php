@php
  $footerSettings = $footerSettings ?? [];
  $defaults = [
    'footer_tagline' => 'Premium barber experience for men who care about detail. Modern cuts, classic style.',
    'footer_address' => '123 Barber Street, City',
    'footer_phone' => '+1 (555) 123-4567',
    'footer_email' => 'info@barbarsden.com',
    'footer_facebook' => '#',
    'footer_instagram' => '#',
    'footer_twitter' => '#',
    'footer_hours_monday_friday' => '9:00 AM - 7:00 PM',
    'footer_hours_saturday' => '8:00 AM - 6:00 PM',
    'footer_hours_sunday' => '10:00 AM - 4:00 PM',
    'footer_copyright' => "© " . date('Y') . " Barbar's Den. All rights reserved.",
    'footer_privacy_link' => '#',
    'footer_terms_link' => '#',
  ];
  
  foreach ($defaults as $key => $default) {
    if (!isset($footerSettings[$key])) {
      $footerSettings[$key] = $default;
    }
  }
@endphp

<footer class="footer-section">
  <div class="container">
    <div class="row g-4 py-5">
      <!-- Brand Column -->
      <div class="col-md-4 col-lg-3">
        <h5 class="footer-brand mb-3">Barbar<span class="text-warning">'s Den</span></h5>
        <p class="footer-text">{{ $footerSettings['footer_tagline'] }}</p>
        <div class="social-links mt-4">
          <a href="{{ $footerSettings['footer_facebook'] }}" class="social-link me-3" aria-label="Facebook">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
          </a>
          <a href="{{ $footerSettings['footer_instagram'] }}" class="social-link me-3" aria-label="Instagram">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
          </a>
          <a href="{{ $footerSettings['footer_twitter'] }}" class="social-link me-3" aria-label="Twitter">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
          </a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-md-4 col-lg-3">
        <h6 class="footer-heading mb-3">Quick Links</h6>
        <ul class="footer-links list-unstyled">
          <li><a href="#services" class="smooth-scroll">Our Services</a></li>
          <li><a href="#contact" class="smooth-scroll">Book Appointment</a></li>
          <li><a href="/book">Online Booking</a></li>
          <li><a href="#about" class="smooth-scroll">About Us</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-md-4 col-lg-3">
        <h6 class="footer-heading mb-3">Contact Us</h6>
        <ul class="footer-contact list-unstyled">
          <li class="mb-2">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" class="me-2"><path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/></svg>
            <span>{{ $footerSettings['footer_address'] }}</span>
          </li>
          <li class="mb-2">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" class="me-2"><path d="M3.654 1.328a.678.678 0 0 0-1.015-.63L1.217 2.28A8 8 0 0 0 0 8c0 4.418 3.582 8 8 8 .847 0 1.669-.138 2.454-.385l-1.757-1.757a4.9 4.9 0 0 1-1.697.923.75.75 0 0 1-1.12-.51c-.09-.457-.09-.914 0-1.37a.75.75 0 0 1 1.12-.51c.415.23.83.345 1.245.345a2.767 2.767 0 0 0 2.767-2.768c0-1.37-.542-2.68-1.508-3.655L3.654 1.328zM7.5 5.5a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5V6a.5.5 0 0 1 .5-.5h1z"/></svg>
            <span>{{ $footerSettings['footer_phone'] }}</span>
          </li>
          <li class="mb-2">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" class="me-2"><path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z"/></svg>
            <span>{{ $footerSettings['footer_email'] }}</span>
          </li>
        </ul>
      </div>

      <!-- Hours -->
      <div class="col-md-12 col-lg-3">
        <h6 class="footer-heading mb-3">Opening Hours</h6>
        <ul class="footer-hours list-unstyled">
          <li class="d-flex justify-content-between mb-2">
            <span>Monday - Friday</span>
            <span class="text-warning">{{ $footerSettings['footer_hours_monday_friday'] }}</span>
          </li>
          <li class="d-flex justify-content-between mb-2">
            <span>Saturday</span>
            <span class="text-warning">{{ $footerSettings['footer_hours_saturday'] }}</span>
          </li>
          <li class="d-flex justify-content-between mb-2">
            <span>Sunday</span>
            <span class="text-warning">{{ $footerSettings['footer_hours_sunday'] }}</span>
          </li>
        </ul>
      </div>
    </div>

    <!-- Bottom Bar -->
    <div class="footer-bottom">
      <div class="gold-line mb-3"></div>
      <div class="row align-items-center">
        <div class="col-md-6 text-md-start text-center mb-2 mb-md-0">
          <p class="mb-0 footer-copyright">{{ $footerSettings['footer_copyright'] }}</p>
        </div>
        <div class="col-md-6 text-md-end text-center">
          <a href="{{ $footerSettings['footer_privacy_link'] }}" class="footer-link me-3">Privacy Policy</a>
          <a href="{{ $footerSettings['footer_terms_link'] }}" class="footer-link">Terms of Service</a>
        </div>
      </div>
    </div>
  </div>
</footer>

