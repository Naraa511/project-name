@if($menus->count())
    @php
        function menu_is_active($menu) {
            if (!$menu->url || $menu->url === '#') {
                foreach ($menu->childrenRecursive ?? [] as $child) {
                    if (menu_is_active($child)) {
                        return true;
                    }
                }
                return false;
            }

            $current = rtrim(url()->current(), '/');
            $target = str_starts_with($menu->url, 'http')
                ? rtrim($menu->url, '/')
                : rtrim(url($menu->url), '/');

            if ($current === $target) {
                return true;
            }

            foreach ($menu->childrenRecursive ?? [] as $child) {
                if (menu_is_active($child)) {
                    return true;
                }
            }

            return false;
        }
    @endphp

    <nav x-data="{ mobileOpen: false }" class="relative w-full bg-[#15803d] shadow-sm">
        {{-- Desktop --}}
        <div class="hidden lg:block">
            <ul class="grid w-full text-white"
                style="grid-template-columns: repeat({{ max($menus->count(), 1) }}, minmax(0, 1fr));">
                @foreach($menus as $menu)
                    @php $active = menu_is_active($menu); @endphp

                    <li class="relative group">
                        <a href="{{ $menu->url ?: '#' }}"
                           class="flex items-center justify-center h-16 px-4 text-base font-medium text-center transition
                                  {{ $active ? 'bg-green-800 text-white' : 'hover:bg-green-700' }}">
                            <span>{{ $menu->name }}</span>

                            @if($menu->childrenRecursive->count())
                                <svg class="w-4 h-4 ml-2 transition duration-200 group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.51a.75.75 0 01-1.08 0l-4.25-4.51a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                </svg>
                            @endif
                        </a>

                        @if($menu->childrenRecursive->count())
                            <div class="absolute left-0 z-50 hidden top-full group-hover:block">
                                @include('DepartmentPage.partials.desktop-submenu', [
                                    'children' => $menu->childrenRecursive,
                                    'level' => 1
                                ])
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Mobile top bar --}}
        <div class="flex items-center justify-between px-4 py-3 text-white lg:hidden">
            <div class="text-base font-semibold">Цэс</div>

            <button @click="mobileOpen = !mobileOpen"
                    type="button"
                    class="inline-flex items-center justify-center w-10 h-10 rounded-md hover:bg-green-700">
                <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

                <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Mobile dropdown --}}
        <div x-show="mobileOpen" x-cloak class="border-t border-green-700 bg-[#15803d] lg:hidden">
            <ul class="divide-y divide-green-700">
                @foreach($menus as $menu)
                    @include('DepartmentPage.partials.mobile-submenu', [
                        'menu' => $menu,
                        'level' => 0
                    ])
                @endforeach
            </ul>
        </div>
    </nav>
@endif