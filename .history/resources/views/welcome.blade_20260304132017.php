<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>{{ config('app.name', 'Laravel') }}</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

  <!-- Styles / Scripts -->
  @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  @else
    <style>
      /* your long fallback tailwind css here (unchanged) */
    </style>
  @endif
</head>



<body class="text-black bg-white">
  <!-- TOP HEADER -->
  
@include('layouts.university.topheader')
  <!-- GREEN MENU BAR -->
  
  <!-- PAGE CONTENT -->
  <main class="px-4 py-6 mx-auto max-w-7xl sm:px-6">
  <!--  @include('layouts.university.training')-->
      @yield('content')
  </main>
  @include('layouts.university.footer')
</body>
</html>