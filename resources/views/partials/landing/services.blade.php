@php
  $services = $services ?? collect([]);
  $defaultImage = 'https://images.unsplash.com/photo-1614284440664-0b7087bc9ecf?auto=format&fit=crop&w=800&q=80';
@endphp

@if($services->count() > 0)
<section id="services" class="section-padding">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Our Services</h2>
      <p class="text-secondary">Precision. Style. Confidence.</p>
    </div>
    <div class="row g-4 align-items-stretch">
      @foreach($services as $service)
        <div class="col-md-4 col-lg-4">
          <div class="service-card p-0 text-center h-100 d-flex flex-column">
            <img src="{{ $service->image_url ?? $defaultImage }}" alt="{{ $service->name }}" style="display: block; width: 100%; height: 200px; object-fit: cover; border-radius: 24px 24px 0 0; flex-shrink: 0;">
            <div class="p-4 d-flex flex-column flex-grow-1">
              <h5>{{ $service->name }}</h5>
              @if($service->description)
                <p class="text-secondary small mb-2">{{ $service->description }}</p>
              @endif
              <span class="price">${{ number_format($service->price, 2) }}</span>
              @if($service->duration)
                <p class="text-muted small mt-2 mb-0">{{ $service->duration }} minutes</p>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@else
<section id="services" class="section-padding">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Our Services</h2>
      <p class="text-secondary">Precision. Style. Confidence.</p>
    </div>
    <div class="row g-4 align-items-stretch">
      <div class="col-md-4">
        <div class="service-card p-0 text-center h-100 d-flex flex-column">
          <img src="{{ $defaultImage }}" alt="Service" style="display: block; width: 100%; height: 200px; object-fit: cover; border-radius: 24px 24px 0 0;">
          <div class="p-4">
            <h5>Service</h5>
            <span class="price">$0.00</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endif

