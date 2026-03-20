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
@include('components.topheader')
<div class="flex gap-8 p-6 mx-auto max-w-7xl">
  {{-- Main Content --}}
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
  <aside class="w-80 sticky top-6 bg-[#eeede6] p-4 rounded shadow">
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