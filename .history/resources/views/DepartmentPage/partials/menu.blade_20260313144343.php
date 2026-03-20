@if($menus->count())
    @php
            if (!$menu->url || $menu->url === '#') {
                if (request()->routeIs('departments.menu.show') && request()->route('menu')) {
                    $routeMenu = request()->route('menu');
                    if ((int)$routeMenu->id === (int)$menu->id) {
                        return true;
                    }
                }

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

    <nav x-data="{ mobileOpen: false }"
         class="relative w-full border-b border-emerald-900/20 bg-gradient-to-r from-emerald-700 via-green-700 to-emerald-800 shadow-[0_8px_24px_rgba(0,0,0,0.10)]">

        {{-- Desktop --}}
        <div class="hidden lg:block">
            <div class="px-4 mx-auto max-w-7xl sm:px-6">
                <ul class="flex items-stretch justify-center text-white">
                    @foreach($menus as $menu)
                        @php $active = menu_is_active($menu); @endphp

                        <li class="relative flex-shrink-0 group">
                            <a href="{{ $menu->url ?: route('departments.menu.show', [$department, $menu->id]) }}"
                            class="relative flex items-center justify-center gap-2 h-16 px-6 text-[15px] font-semibold tracking-wide transition-all duration-200
                                    {{ $active
                                            ? 'text-white'
                                            : 'text-white/95 hover:text-white' }}">

                                <span class="relative z-10">{{ $menu->name }}</span>

                                @if($menu->childrenRecursive->count())
                                    <svg class="relative z-10 w-4 h-4 transition duration-200 group-hover:rotate-180"
                                         viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.51a.75.75 0 01-1.08 0l-4.25-4.51a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                    </svg>
                                @endif

                                {{-- Active / hover background --}}
                                <span class="absolute inset-x-2 inset-y-2 rounded-xl transition-all duration-200
                                             {{ $active
                                                ? 'bg-white/16 ring-1 ring-white/15'
                                                : 'bg-transparent group-hover:bg-white/10 group-hover:ring-1 group-hover:ring-white/10' }}">
                                </span>

                                {{-- Bottom accent line --}}
                                <span class="absolute bottom-0 left-1/2 h-[3px] w-0 -translate-x-1/2 rounded-full bg-white transition-all duration-300
                                             {{ $active ? 'w-10' : 'group-hover:w-8' }}">
                                </span>
                            </a>

                            @if($menu->childrenRecursive->count())
                                <div class="absolute z-50 hidden pt-3 -translate-x-1/2 left-1/2 top-full group-hover:block">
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
        </div>

        {{-- Mobile top bar --}}
        <div class="lg:hidden">
            <div class="flex items-center justify-between px-4 py-3 text-white">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white/10 ring-1 ring-white/10">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </span>
                    <div>
                        <div class="text-sm font-bold tracking-wide">Цэс</div>
                        <div class="text-[11px] text-white/70">Navigation Menu</div>
                    </div>
                </div>

                <button @click="mobileOpen = !mobileOpen"
                        type="button"
                        class="inline-flex items-center justify-center transition w-11 h-11 rounded-xl bg-white/10 ring-1 ring-white/10 hover:bg-white/15">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Mobile dropdown --}}
            <div x-show="mobileOpen"
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="border-t border-white/10 bg-emerald-800/95 backdrop-blur-sm">
                <ul class="px-3 py-2 space-y-2">
                    @foreach($menus as $menu)
                        @include('DepartmentPage.partials.mobile-submenu', [
                            'menu' => $menu,
                            'level' => 0
                        ])
                    @endforeach
                </ul>
            </div>
        </div>
    </nav>
@endif