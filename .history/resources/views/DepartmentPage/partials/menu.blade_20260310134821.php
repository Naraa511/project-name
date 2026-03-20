@if($menus->count())
    <nav class="w-full bg-[#15803d] shadow-sm">
        <div class="overflow-x-auto">
            <ul class="flex text-white min-w-max md:grid md:w-full"
                style="grid-template-columns: repeat({{ max($menus->count(), 1) }}, minmax(0, 1fr));">
                @foreach($menus as $menu)
                    <li class="relative group">
                        <a href="{{ $menu->url ?: '#' }}"
                           class="flex items-center justify-center h-16 px-6 text-base font-medium transition whitespace-nowrap hover:bg-green-700">
                            {{ $menu->name }}
                        </a>

                        @if($menu->children->count())
                            <ul class="absolute left-0 z-50 hidden min-w-[220px] overflow-hidden bg-white rounded-b-lg shadow-lg top-full group-hover:block">
                                @foreach($menu->children as $child)
                                    <li>
                                        <a href="{{ $child->url ?: '#' }}"
                                           class="block px-4 py-3 text-sm text-gray-800 transition hover:bg-gray-100">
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