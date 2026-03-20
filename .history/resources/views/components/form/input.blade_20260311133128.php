@props([
    'name',
    'type' => 'text',
    'value' => '',
])

@php
    $hasError = $errors->has($name);

    $baseClass = 'w-full px-4 py-3 text-sm text-slate-900 transition bg-white border rounded-2xl placeholder-slate-400 focus:ring-4';
    $stateClass = $hasError
        ? 'border-red-300 focus:border-red-500 focus:ring-red-100'
        : 'border-slate-200 focus:border-sky-500 focus:ring-sky-100';
@endphp

<input
    id="{{ $name }}"
    name="{{ $name }}"
    type="{{ $type }}"
    value="{{ old($name, $value) }}"
    {{ $attributes->merge(['class' => "$baseClass $stateClass"]) }}
>