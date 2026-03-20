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

@php
  $menus = [
    ['label' => 'Нүүр', 'url' => url('#')],
    ['label' => 'ХААИС', 'url' => url('#')],
    ['label' => 'Удирдах зөвлөл', 'url' => url('#')],
    ['label' => 'Сургалт', 'url' => url('/')],
    ['label' => 'Эрдэм шинжилгээ, инновац', 'url' => url('#')],
    ['label' => 'Хөгжлийн бодлого', 'url' => url('#')],
    ['label' => 'Хамтын ажиллагаа', 'url' => url('#')],
    ['label' => 'Ректорын ажлын алба', 'url' => url('#')],
    ['label' => 'Оюутан', 'url' => url('#')],
    
  ];
@endphp

<body class="text-black bg-white">
  <!-- TOP HEADER -->
  
@include('components.topheader')
  <!-- GREEN MENU BAR -->
  <div class="bg-[#15803d] border-t border-green-600">
    <div class="px-4 py-3 mx-auto max-w-7xl sm:px-6">
        
      <ul class="flex flex-wrap items-center gap-x-6 gap-y-2">
        @foreach ($menus as $item)
          <li>
            <a href="{{ $item['url'] }}" class="text-sm text-white sm:text-base hover:underline">
              {{ $item['label'] }}
            </a>
          </li>
        @endforeach
      </ul>
    </div>
  </div>

  <!-- PAGE CONTENT -->
  <main class="px-4 py-6 mx-auto max-w-7xl sm:px-6">
    @include('layouts.training')
  </main>
</body>
</html>