@if($menus->count())
    <nav class="w-full bg-[#15803d] border-b border-green-700 shadow-sm">
        <ul class="grid w-full grid-cols-{{ min($menus->count(), 6) }} text-white">
            @foreach($menus as $menu)
                <li class="relative group">
                    <a href="{{ $menu->url ?: '#' }}"
                       class="flex items-center justify-center h-16 px-6 text-base font-medium tracking-wide transition-colors duration-200 hover:bg-green-700">
                        {{ $menu->name }}

                        @if($menu->children->count())
                            <svg class="w-4 h-4 ml-2 transition-transform duration-200 group-hover:rotate-180"
                                 viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.51a.75.75 0 01-1.08 0l-4.25-4.51a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        @endif
                    </a>

                    @if($menu->children->count())
                        <ul class="absolute left-0 z-50 hidden min-w-[240px] overflow-hidden bg-white border border-gray-100 rounded-b-xl shadow-xl top-full group-hover:block">
                            @foreach($menu->children as $child)
                                <li>
                                    <a href="{{ $child->url ?: '#' }}"
                                       class="block px-5 py-3 text-sm font-medium text-gray-700 transition hover:bg-green-50 hover:text-green-700">
                                        {{ $child->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>
@endif