@if($menus->count())
<nav class="shadow-md bg-gradient-to-r from-green-700 to-green-800">
    <div class="px-4 mx-auto max-w-7xl sm:px-6">
        <ul class="flex flex-wrap items-center gap-2 py-3 text-white">

            @foreach($menus as $menu)
                <li class="relative group">

                    {{-- Parent menu --}}
                    <a href="{{ $menu->url ?: '#' }}"
                       class="flex items-center gap-1 px-4 py-2 text-sm font-semibold transition-all rounded-md sm:text-base hover:bg-green-600 hover:shadow">

                        {{ $menu->name }}

                        @if($menu->children->count())
                            <svg class="w-4 h-4 transition-transform group-hover:rotate-180"
                                 xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M19 9l-7 7-7-7" />
                            </svg>
                        @endif
                    </a>

                    {{-- Dropdown --}}
                    @if($menu->children->count())
                        <ul class="absolute left-0 z-50 hidden w-56 py-2 mt-2 bg-white border border-gray-100 rounded-lg shadow-lg group-hover:block">

                            @foreach($menu->children as $child)
                                <li>
                                    <a href="{{ $child->url ?: '#' }}"
                                       class="block px-4 py-2 text-sm text-gray-700 transition hover:bg-green-50 hover:text-green-700">

                                        {{ $child->name }}
                                    </a>
                                </li>
                            @endforeach

                        </ul>
                    @endif

                </li>
            @endforeach

        </ul>
    </div>
</nav>
@endif