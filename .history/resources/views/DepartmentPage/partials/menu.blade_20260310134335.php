@if($menus->count())
    <nav class="w-full bg-[#15803d]">
        <ul class="grid w-full text-white" style="grid-template-columns: repeat({{ $menus->count() }}, minmax(0, 1fr));">
            @foreach($menus as $menu)
                <li class="relative group">
                    <a href="{{ $menu->url ?: '#' }}"
                       class="flex items-center justify-center h-16 text-xl font-normal transition hover:bg-green-700">
                        {{ $menu->name }}
                    </a>

                    @if($menu->children->count())
                        <ul class="absolute left-0 z-50 hidden min-w-[220px] bg-white rounded-md shadow-lg top-full group-hover:block">
                            @foreach($menu->children as $child)
                                <li>
                                    <a href="{{ $child->url ?: '#' }}"
                                       class="block px-4 py-3 text-sm text-gray-800 hover:bg-gray-100">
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