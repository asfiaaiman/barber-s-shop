<!DOCTYPE html>
<html lang="en">
<head>
  @include('partials.landing.head')
</head>
<body>
  @include('partials.landing.intro')
  @include('partials.landing.navbar')

  @yield('content')

  @include('partials.landing.footer')
  @include('partials.landing.scripts')
</body>
</html>

