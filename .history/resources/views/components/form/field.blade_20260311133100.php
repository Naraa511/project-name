@props([
    'name',
    'label' => '',
    'required' => false,
    'error' => null,
    'hint' => null,
])

<div {{ $attributes->class(['space-y-2']) }}>
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-semibold text-slate-700">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    {{ $slot }}

    @if($hint)
        <p class="text-xs text-slate-500">{{ $hint }}</p>
    @endif

    @if($error)
        <p class="text-sm text-red-600">{{ $error }}</p>
    @endif
</div>