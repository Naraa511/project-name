<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>


<header class="w-full bg-white border-b border-gray-200">
    <div class="px-4 mx-auto max-w-7xl sm:px-6">
      <div class="flex items-center justify-between h-16 gap-4 sm:h-20">

        <!-- Left: Logo + Title -->
        <a href="{{ url('/departments/'.$department->id) }}" class="flex items-center min-w-0 gap-3">
          <img
            src="{{ asset('muls_logo.png') }}"
            alt="MULS"
            class="object-contain w-10 h-10 sm:w-11 sm:h-11 shrink-0"
          />

          <div class="min-w-0 leading-tight">
            <div class="text-[12px] sm:text-[14px] font-bold tracking-wide text-green-800 truncate">
              {{ Str::upper($department->name) }}
            </div>
            <div class="text-[10px] sm:text-[11px] font-semibold tracking-wide text-gray-500 uppercase truncate">
              MONGOLIAN UNIVERSITY OF LIFE SCIENCES
            </div>
          </div>
        </a>
        <!--  DepartmentMenu -->

        <!-- Desktop Nav -->
        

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
<!-- {{-- Page content энд солигдоно --}}
    @php
      $menus = [
        ['label' => 'Нүүр', 'url' => url('/departments/'.$department->id)],
        ['label' => 'Танилцуулга', 'url' => url('#')],
        ['label' => 'Сургалтын орчин', 'url' => url('#')],
        ['label' => 'Сургалт', 'url' => url('#')],
        ['label' => 'Мэдээ, мэдээлэл', 'url' => url('#')],
        ['label' => 'Эрдэм шинжилгээ', 'url' => url('#')],
        ['label' => 'Гадаад харилцаа', 'url' => url('#')],
      ];
    @endphp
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
</div> -->

<ul>
    @foreach($menus as $menu)
        <li>
            <a href="{{ $menu->url ?: '#' }}">{{ $menu->name }}</a>

            @if($menu->children->count())
                <ul style="margin-left: 20px;">
                    @foreach($menu->children as $child)
                        <li>
                            <a href="{{ $child->url ?: '#' }}">{{ $child->name }}</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </li>
    @endforeach
</ul>
<div class="container">
    @yield('content')
</div>
  
<div class="flex flex-col gap-10 p-6 mx-auto max-w-7xl lg:flex-row">

<main class="flex-1 space-y-10">

<!-- HERO / BANNER -->
<div class="overflow-hidden bg-gray-100 rounded-xl">
    <img src="{{ asset('department_banner.jpg') }}" 
         class="object-cover w-full h-[320px]" 
         alt="Department Banner">
</div>


<!-- ABOUT SECTION -->
<section class="space-y-4">
    <h2 class="text-2xl font-bold text-gray-800">
        {{ $department->name }} тэнхимийн танилцуулга
    </h2>

    <p class="leading-relaxed text-justify text-gray-700">
        {{ $department->name }} тэнхим нь Монгол Улсын Хөдөө Аж Ахуйн Их
        Сургуулийн бүрэлдэхүүнд багтдаг бөгөөд мэргэжлийн өндөр
        чадвартай боловсон хүчин бэлтгэх зорилготойгоор сургалт,
        судалгаа, үйлдвэрлэлийн уялдаа холбоог ханган ажилладаг. Тус тэнхим нь орчин үеийн лаборатори, сургалтын орчин,
        судалгааны багтай бөгөөд оюутнуудыг практикт суурилсан
        сургалтаар бэлтгэдэг.
    </p>

</section>


<!-- PROGRAMS -->
<section>
    <h2 class="mb-4 text-2xl font-bold text-gray-800">
        Сургалтын хөтөлбөрүүд
    </h2>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

        @foreach($department->programs as $program)
        <div class="p-5 transition bg-white border rounded-lg hover:shadow-md">
            <h3 class="text-lg font-semibold text-green-700">
                {{ $program->name }}
            </h3>

            @if($program->description)
            <p class="mt-2 text-sm text-gray-600 line-clamp-3">
                {{ $program->description }}
            </p>
            @endif
        </div>
        @endforeach

    </div>
</section>


<!-- NEWS -->
<section>
    <h2 class="mb-4 text-2xl font-bold text-gray-800">
        Сүүлийн мэдээ
    </h2>

    <div class="grid gap-6 md:grid-cols-3">

        <div class="overflow-hidden bg-white border rounded-lg">
            <img src="{{ asset('news1.jpg') }}" class="object-cover w-full h-40">
            <div class="p-4">
                <h4 class="font-semibold">Оюутны эрдэм шинжилгээний хурал</h4>
                <p class="mt-1 text-sm text-gray-600">
                    Тэнхимийн оюутнуудын эрдэм шинжилгээний хурал амжилттай боллоо.
                </p>
            </div>
        </div>

        <div class="overflow-hidden bg-white border rounded-lg">
            <img src="{{ asset('news2.jpg') }}" class="object-cover w-full h-40">
            <div class="p-4">
                <h4 class="font-semibold">Шинэ лаборатори нээгдлээ</h4>
                <p class="mt-1 text-sm text-gray-600">
                    Орчин үеийн тоног төхөөрөмж бүхий лаборатори ашиглалтад орлоо.
                </p>
            </div>
        </div>

        <div class="overflow-hidden bg-white border rounded-lg">
            <img src="{{ asset('news3.jpg') }}" class="object-cover w-full h-40">
            <div class="p-4">
                <h4 class="font-semibold">Олон улсын хамтын ажиллагаа</h4>
                <p class="mt-1 text-sm text-gray-600">
                    Гадаадын их сургуулиудтай хамтарсан судалгааны төсөл эхэллээ.
                </p>
            </div>
        </div>

    </div>
</section>


</main>
</div>


<footer class="bg-[#15803d] text-white">
  <div class="px-4 py-10 mx-auto max-w-7xl sm:px-6 lg:px-10">

    <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">

      
      <div class="flex items-start gap-4 lg:flex-col">
        <img
          src="{{ asset('footer_logo.png') }}"
          alt="MULS"
          class="object-contain w-full h-80 shrink-0"
        />
      </div>

      {{-- COLUMN 1 --}}
      <div>
        <h3 class="mb-4 text-lg font-semibold">Бүрэлдэхүүн сургууль</h3>
        <ul class="space-y-2 text-[15px] leading-relaxed text-white/95">
          <li><a href="#" class="hover:underline">Мал эмнэлгийн сургууль</a></li>
          <li><a href="#" class="hover:underline">Мал аж ахуй, Биотехнологийн сургууль</a></li>
          <li><a href="#" class="hover:underline">Инженер технологийн сургууль</a></li>
          <li><a href="#" class="hover:underline">Агроэкологийн сургууль</a></li>
          <li><a href="#" class="hover:underline">Эдийн засаг бизнесийн сургууль</a></li>
          <li><a href="#" class="hover:underline">Хэрэглээний шинжлэх ухааны сургууль</a></li>
        </ul>
      </div>

      {{-- COLUMN 2 --}}
      <div class="space-y-8">
        <div>
          <h3 class="mb-4 text-lg font-semibold">Салбар сургууль</h3>
          <ul class="space-y-2 text-[15px] leading-relaxed text-white/95">
            <li><a href="#" class="hover:underline">Баянхонгор аймаг дахь салбар сургууль</a></li>
            <li><a href="#" class="hover:underline">Дархан-Уул аймаг дахь салбар сургууль</a></li>
          </ul>
        </div>

        <div>
          <h3 class="mb-4 text-lg font-semibold">Харьяа политехникийн коллеж</h3>
          <ul class="space-y-2 text-[15px] leading-relaxed text-white/95">
            <li><a href="#" class="hover:underline">Булган аймаг дахь политехникийн коллеж</a></li>
            <li><a href="#" class="hover:underline">Сэлэнгэ аймаг дахь политехникийн коллеж</a></li>
            <li><a href="#" class="hover:underline">Төв аймаг дахь политехникийн коллеж</a></li>
          </ul>
        </div>
      </div>

      {{-- COLUMN 3: Contact --}}
      <div>
        <h3 class="mb-4 text-lg font-semibold">Холбоо барих</h3>

        <ul class="space-y-3 text-[15px] leading-relaxed text-white/95">
          <li class="flex gap-3">
            {{-- Location icon --}}
            <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M12 22s7-5.2 7-12a7 7 0 10-14 0c0 6.8 7 12 7 12z" stroke="currentColor" stroke-width="2"/>
              <path d="M12 13a3 3 0 100-6 3 3 0 000 6z" stroke="currentColor" stroke-width="2"/>
            </svg>
            <span>17029 Улаанбаатар, Хан-Уул дүүрэг, 22-р хороо, Зайсан</span>
          </li>

          <li class="flex gap-3">
            {{-- Phone icon --}}
            <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M6.5 3h3l1 5-2 1c1 3 3 5 6 6l1-2 5 1v3c0 1-1 2-2 2C10 19 5 14 4.5 5c0-1 1-2 2-2z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
            </svg>
            <span>976-75107777, 976-11-341377</span>
          </li>

          <li class="flex gap-3">
            {{-- Email icon --}}
            <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M4 6h16v12H4V6z" stroke="currentColor" stroke-width="2"/>
              <path d="M4 7l8 6 8-6" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
            </svg>
            <a href="mailto:international@muls.edu.mn" class="hover:underline">international@muls.edu.mn</a>
          </li>

          <li class="flex gap-3">
            <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M4 6h16v12H4V6z" stroke="currentColor" stroke-width="2"/>
              <path d="M4 7l8 6 8-6" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
            </svg>
            <a href="mailto:info@muls.edu.mn" class="hover:underline">info@muls.edu.mn</a>
          </li>

          <li class="flex gap-3">
            <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M4 6h16v12H4V6z" stroke="currentColor" stroke-width="2"/>
              <path d="M4 7l8 6 8-6" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
            </svg>
            <a href="#" class="hover:underline">Санал хүсэлт илгээх</a>
          </li>
        </ul>

      </div>

    </div>

    {{-- Bottom small bar --}}
    <div class="flex flex-col gap-2 pt-6 mt-10 text-sm border-t border-white/20 text-white/80 sm:flex-row sm:items-center sm:justify-between">
      <div>© {{ date('Y') }} Монгол Улсын Хөдөө Аж Ахуйн Их Сургууль</div>
      <div class="text-white/70">All rights reserved.</div>
    </div>

  </div>
</footer>

</body>
</html>


<!-- <div class="max-w-6xl p-6 mx-auto">
    <h1 class="text-3xl font-bold text-slate-900">{{ $department->name }}</h1>

    @if($department->description)
        <p class="mt-3 text-slate-600">{{ $department->description }}</p>
    @endif

    <h2 class="mt-10 text-xl font-semibold">Хөтөлбөрүүд</h2>

    <div class="grid gap-4 mt-4 md:grid-cols-2">
        @foreach($department->programs as $program)
            <div class="p-4 bg-white border rounded-xl">
                <div class="font-semibold text-slate-900">{{ $program->name }}</div>
                @if($program->description)
                    <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ $program->description }}</p>
                @endif
            </div>
        @endforeach
    </div> -->
