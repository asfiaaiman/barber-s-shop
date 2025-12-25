@php
  $heroContent = $heroContent ?? [
    'heading' => 'Modern Cuts.',
    'heading_highlight' => 'Classic Style.',
    'description' => 'Premium barber experience for men who care about detail.',
    'button_text' => 'Book Appointment',
    'button_link' => '#contact',
  ];
@endphp

<section class="hero text-center">
  <svg viewBox="0 0 200 200">
    <circle cx="100" cy="100" r="90" />
  </svg>
  <div class="container">
    <div class="gold-line"></div>
    <h1 class="display-3 fw-bold">{{ $heroContent['heading'] }}<br><span>{{ $heroContent['heading_highlight'] }}</span></h1>
    <p class="lead mt-3">{{ $heroContent['description'] }}</p>
    <a href="{{ $heroContent['button_link'] }}" class="btn btn-warning btn-lg rounded-pill mt-4 magnetic-btn">{{ $heroContent['button_text'] }}</a>
  </div>
</section>

