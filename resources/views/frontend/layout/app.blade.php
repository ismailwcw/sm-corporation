<!DOCTYPE html>
<html lang="en">

@include('frontend.layout.head')

<body class="index-page">

  @include('frontend.layout.header')

  <main class="main">
  @yield('content')
  </main>

  @include('frontend.layout.footer')

 <!-- pre loader and scroll top -->
  @include('frontend.layout.preloader')
  <!-- JS section -->
   @include('frontend.layout.scripts')
</body>

</html>