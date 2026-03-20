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
      
    </style>
  @endif
</head>
@include('layouts.university.topheader')
      @foreach($programs as $program)

<li class="pb-2 border-b">

    <a href="{{ route('departments.show', $program->department_id) }}"
       class="font-medium text-indigo-600 hover:underline">

        {{ $program->name }}

    </a>

    <div class="text-sm text-gray-500">
        {{ $program->department?->school?->name }}
        →
        {{ $program->department?->name }}
    </div>

</li>

@endforeach
@include('layouts.university.footer')