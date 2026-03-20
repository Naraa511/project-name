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
    ['label' => 'Холбоо барих', 'url' => url('#')],
  ];
@endphp

<body class="text-black bg-white">
  <!-- TOP HEADER -->
  <header class="w-full bg-white border-b border-gray-200">
    <div class="px-4 mx-auto max-w-7xl sm:px-6">
      <div class="flex items-center justify-between h-16 gap-4 sm:h-20">

        <!-- Left: Logo + Title -->
        <a href="{{ url('/') }}" class="flex items-center min-w-0 gap-3">
          <img
            src="{{ asset('muls_logo.png') }}"
            alt="MULS"
            class="object-contain w-10 h-10 sm:w-11 sm:h-11 shrink-0"
          />

          <div class="min-w-0 leading-tight">
            <div class="text-[12px] sm:text-[14px] font-bold tracking-wide text-green-800 truncate">
              ХӨДӨӨ АЖ АХУЙН ИХ СУРГУУЛЬ
            </div>
            <div class="text-[10px] sm:text-[11px] font-semibold tracking-wide text-gray-500 uppercase truncate">
              MONGOLIAN UNIVERSITY OF LIFE SCIENCES
            </div>
          </div>
        </a>

        <!-- Desktop Nav -->
        <nav class="items-center hidden gap-6 md:flex lg:gap-10">
          <a href="#"
             class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-black transition duration-200 bg-pink-400 rounded-md lg:px-6 hover:bg-pink-600">
            ЭЛСЭЛТИЙН БҮРТГЭЛ
          </a>

          <a href="{{ url('/') }}" class="text-sm text-gray-500 transition hover:text-gray-900">
            Бүтэц бүрэлдэхүүн
          </a>

          <a href="{{ url('/') }}" class="text-sm text-gray-500 transition hover:text-gray-900">
            Төгсөгчид
          </a>
        </nav>

        <!-- Mobile Menu Button (no JS) -->
        <div class="md:hidden">
          <input id="mobileMenu" type="checkbox" class="hidden peer">
          <label for="mobileMenu"
                 class="inline-flex items-center justify-center w-10 h-10 border border-gray-200 rounded-md cursor-pointer hover:bg-gray-50">
            <!-- simple hamburger -->
            <span class="sr-only">Open menu</span>
            <div class="space-y-1.5">
              <div class="w-6 h-0.5 bg-gray-900"></div>
              <div class="w-6 h-0.5 bg-gray-900"></div>
              <div class="w-6 h-0.5 bg-gray-900"></div>
            </div>
          </label>

          <!-- Mobile Dropdown -->
          <div class="absolute left-0 right-0 hidden bg-white border-b border-gray-200 shadow-sm top-16 sm:top-20 peer-checked:block">
            <div class="px-4 py-4 mx-auto space-y-3 max-w-7xl sm:px-6">
              <a href="#"
                 class="inline-flex items-center justify-center w-full px-4 py-2 text-sm font-semibold text-black bg-pink-400 rounded-md hover:bg-pink-600">
                ЭЛСЭЛТИЙН БҮРТГЭЛ
              </a>

              <a href="{{ url('/') }}" class="block text-sm text-gray-700 hover:text-gray-900">
                Бүтэц бүрэлдэхүүн
              </a>

              <a href="{{ url('/') }}" class="block text-sm text-gray-700 hover:text-gray-900">
                Төгсөгчид
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </header>

<!-- GREEN MENU BAR (scroll on mobile, wrap on desktop) -->
<div class="bg-[#15803d] border-t border-green-600">
  <div class="px-4 py-3 mx-auto max-w-7xl sm:px-6">

    <!-- mobile: horizontal scroll -->
    <div class="px-4 -mx-4 overflow-x-auto sm:mx-0 sm:px-0 sm:overflow-visible">
      <ul class="flex items-center flex-nowrap sm:flex-wrap gap-x-6 gap-y-2 whitespace-nowrap">
        @foreach ($menus as $item)
          <li class="shrink-0">
            <a href="{{ $item['url'] }}"
               class="inline-block py-1 text-sm text-white sm:text-base hover:underline">
              {{ $item['label'] }}
            </a>
          </li>
        @endforeach
      </ul>
    </div>

  </div>
</div>

  <!-- PAGE CONTENT -->
  <main class="px-4 py-6 mx-auto max-w-7xl sm:px-6">
    @include('layouts.training')
  </main>
</body>
</html>