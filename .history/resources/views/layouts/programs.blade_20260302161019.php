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
