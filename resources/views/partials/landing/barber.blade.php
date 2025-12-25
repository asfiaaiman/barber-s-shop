@php
  $barbers = $barbers ?? collect([]);
  $defaultImage = 'https://images.unsplash.com/photo-1588776814546-1d5edb1dfc1f?auto=format&fit=crop&w=800&q=80';
  $defaultDescription = 'Professional barber with years of experience';
@endphp

@if($barbers->count() > 0)
<section id="about" class="section-padding">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Our Barbers</h2>
      <div class="gold-line"></div>
    </div>
    <div class="row justify-content-center g-4">
      @foreach($barbers as $barber)
        <div class="col-md-{{ $barbers->count() > 1 ? '6' : '5' }} col-lg-{{ $barbers->count() > 2 ? '4' : ($barbers->count() > 1 ? '6' : '5') }}">
          <div class="barber-card">
            <img src="{{ $defaultImage }}" alt="{{ $barber->name }}">
            <div class="barber-info text-center">
              <h4 class="fw-bold">{{ $barber->name }}</h4>
              <p class="text-secondary">{{ $barber->description ?? $defaultDescription }}</p>
              @if($barber->phone)
                <p class="text-muted small mt-2 mb-0">{{ $barber->phone }}</p>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@else
<section id="about" class="section-padding">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Master Barber</h2>
      <div class="gold-line"></div>
    </div>
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="barber-card">
          <img src="{{ $defaultImage }}" alt="Master Barber">
          <div class="barber-info text-center">
            <h4 class="fw-bold">Master Barber</h4>
            <p class="text-secondary">{{ $defaultDescription }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endif

