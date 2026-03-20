@php
    $hasChildren = $menu->childrenRecursive->count() > 0;
    $active = menu_is_active($menu);
    $padding = 16 + ($level * 16);
@endphp

<li x-data="{ open: {{ $active ? 'true' : 'false' }} }" class="text-white">
    <div class="overflow-hidden rounded-2xl {{ $active ? 'bg-white/14 ring-1 ring-white/10' : 'bg-white/5' }}">
        <div class="flex items-center">
            <a href="{{ $menu->url ?: route('departments.menu.show', [$department, $menu->id]) }}"
               class="flex-1 py-3.5 pr-4 text-sm font-medium transition {{ $active ? 'text-white' : 'text-white/90 hover:text-white' }}"
               style="padding-left: {{ $padding }}px;">
                {{ $menu->name }}
            </a>

            @if($hasChildren)
                <button type="button"
                        @click="open = !open"
                        class="px-4 py-3.5 transition hover:bg-white/10">
                    <svg class="w-4 h-4 transition duration-200"
                         :class="{ 'rotate-180': open }"
                         viewBox="0 0 20 20"
                         fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.51a.75.75 0 01-1.08 0l-4.25-4.51a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                    </svg>
                </button>
            @endif
        </div>

        @if($hasChildren)
            <div x-show="open"
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-1">
                <ul class="px-2 pb-2 space-y-2">
                    @foreach($menu->childrenRecursive as $child)
                        @include('DepartmentPage.partials.mobile-submenu', [
                            'menu' => $child,
                            'level' => $level + 1,
                            'department' => $department
                        ])
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</li>