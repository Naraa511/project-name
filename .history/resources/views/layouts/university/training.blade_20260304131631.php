<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow dark:bg-gray-800">
                    <div class="px-4 py-6 mx-auto max-w-7xl sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset
@php
  $data = [
    [
      'number' => 1,
      'title' => 'Суралцагчид',
      'items' => [
        'Бакалавр оюутан: 4087',
        'Хос хөтөлбөрийн оюутан: 50',
        'Бакалаврын гадаад оюутан: 96',
        'Магистрант: 268',
        'Докторант: 430',
        'Ахисан түвшний гадаад суралцагч: 213',
      ],
    ],
    [
      'number' => 2,
      'title' => 'Багш, ажилтнууд',
      'items' => [
        'Үндсэн багш: 354',
        'Гадаад багш: 4',
        'Ажилтнууд: 294',
      ],
    ],
    [
      'number' => 3,
      'title' => 'Багшлах бүрэлдэхүүний бүтэц',
      'items' => [
        'Докторын зэрэгтэй багш: 196',
        'Магистрын зэрэгтэй багш: 158',
        'Профессор багш: 15',
        'Дэд профессор багш: 84',
        'Ахлах багш: 117',
        'Багш: 79',
        'Дадлагажигч багш: 40',
        'Зөвлөх профессор: 19',
      ],
    ],
  ];
@endphp

<div class="flex flex-col gap-8 p-6 mx-auto max-w-7xl lg:flex-row">
  <main class="flex-1 space-y-6">
    <h1 class="text-xl font-bold text-right text-green-600">СУРГАЛТ</h1>
    <hr class="border-gray-300" />

    <p class="leading-relaxed text-justify text-gray-700">
      ХААИС нь 100 гаруй жилийн тэртээ Малын эмч, Зоотехникч мэргэжилтэн
      бэлтгэх түүхэн замналынхаа анхны хуудсыг нээж байсан бол өнөөдөр
      бүрэлдэхүүний 6 сургууль, орон нутгийн салбар 2 сургууль,
      политехникийн 3 коллеж, харьяа ахлах сургуультай болж сургалт-эрдэм
      шинжилгээ, үйлдвэрлэлийн гурвалсан холбоо бүхий шаталсан сургалт
      явуулдаг, үндэсний хэмжээнд тэргүүлэх, ууган их сургуулиудын нэг
      болжээ.
    </p>

    <p class="leading-relaxed text-justify text-gray-700">
      Сургалт эрхэлсэн нэгж нь Сургалтын бодлого, зохицуулалтын газар, Багш,
      оюутны хөгжлийн газрын бүтэц, бүрэлдэхүүнтэйгээр суралцагч, профессор,
      багш, хөтөлбөрт оролцогч талуудад үндсэн чиг үүргийн хүрээнд бүх талын
      үйлчилгээ үзүүлэн, элсэлт-сургалт-судалгаа-төгсөлтийн үйл ажиллагааг
      зохион байгуулж байна.
    </p>

    {{-- Images section --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
      <div class="relative">
        <a href="{{ 'programs-list'}}">
          <img
            src="{{ asset('covers.jpg') }}"
            alt="Бакалаврын сургалт"
            class="object-cover w-full h-48 rounded"
          />
          <div class="absolute bottom-0 left-0 w-full p-2 font-semibold text-center text-white bg-green-600 rounded-b">
           @yield('content')
          Бакалаврын сургалт
          </div>
        </a>
      </div>

      <div class="relative">
        <a href="{{ url('/master-phd') }}">
          <img
            src="{{ asset('covers.jpg') }}"
            alt="Магистр, Докторын сургалт"
            class="object-cover w-full h-48 rounded"
          />
          <div class="absolute bottom-0 left-0 w-full p-2 font-semibold text-center text-white bg-green-600 rounded-b">
            Магистр, Докторын сургалт
          </div>
        </a>
      </div>

      <div class="relative">
        <a href="{{ url('/online') }}">
          <img
            src="{{ asset('covers.jpg') }}"
            alt="Цахим сургалт"
            class="object-cover w-full h-48 rounded"
          />
          <div class="absolute bottom-0 left-0 w-full p-2 font-semibold text-center text-white bg-green-600 rounded-b">
            Цахим сургалт
          </div>
        </a>
      </div>
    </div>
  </main>

  {{-- Sidebar --}}
 <aside class="w-full lg:w-80 lg:sticky lg:top-6 bg-[#eeede6] p-4 rounded shadow">
    <h2 class="mb-4 text-gray-500">ХААИС Тоон мэдээлэл</h2>

    <ul class="space-y-6">
      @foreach ($data as $section)
        <li>
          <div class="flex items-center gap-2 mb-2">
            <span class="text-2xl font-bold text-green-600">
              {{ $section['number'] }}
            </span>
            <span class="font-semibold text-justify">
              {{ $section['title'] }}
            </span>
          </div>

          <ul class="ml-6 space-y-1 text-justify text-gray-700 list-disc">
            @foreach ($section['items'] as $idx => $item)
              <li>{{ $item }}</li>
            @endforeach
          </ul>

          <hr class="my-3 border-gray-200" />
        </li>
      @endforeach
    </ul>
  </aside>
</div>
