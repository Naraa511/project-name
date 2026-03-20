@php
    $hasChildren = $menu->childrenRecursive->count() > 0;
    $active = menu_is_active($menu);
    $padding = match($level) {
        0 => 'pl-4',
        1 => 'pl-8',
        2 => 'pl-12',
        default => 'pl-16',
    };
@endphp

<li x-data="{ open: {{ $active ? 'true' : 'false' }} }" class="text-white">
    <div class="flex items-center">
        <a href="{{ $menu->url ?: '#' }}"
           class="flex-1 py-4 pr-4 {{ $padding }} {{ $active ? 'bg-green-800 font-semibold' : '' }}">
            {{ $menu->name }}
        </a>

        @if($hasChildren && $level < 2)
            <button type="button"
                    @click="open = !open"
                    class="px-4 py-4 hover:bg-green-700">
                <svg class="w-4 h-4 transition duration-200" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.51a.75.75 0 01-1.08 0l-4.25-4.51a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                </svg>
            </button>
        @endif
    </div>

    @if($hasChildren && $level < 2)
        <ul x-show="open" x-cloak class="bg-green-700/40">
            @foreach($menu->childrenRecursive as $child)
                @include('DepartmentPage.partials.mobile-submenu', [
                    'menu' => $child,
                    'level' => $level + 1
                ])
            @endforeach
        </ul>
    @endif
</li>