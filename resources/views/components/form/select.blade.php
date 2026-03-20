@props([
    'name',
])

@php
    $hasError = $errors->has($name);

    $baseClass = 'w-full px-4 py-3 text-sm text-slate-900 transition bg-white border rounded-2xl focus:ring-4';
    $stateClass = $hasError
        ? 'border-red-300 focus:border-red-500 focus:ring-red-100'
        : 'border-slate-200 focus:border-sky-500 focus:ring-sky-100';
@endphp

<select
    id="{{ $name }}"
    name="{{ $name }}"
    {{ $attributes->merge(['class' => "$baseClass $stateClass"]) }}
>
    {{ $slot }}
</select>