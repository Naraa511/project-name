@if($menus->count())
    <div class="w-full bg-[#15803d] border-t border-green-600">
        <div class="px-4 mx-auto max-w-7xl sm:px-6">
            <ul class="flex items-center justify-between h-16 gap-4 sm:h-20">
                @foreach($menus as $menu)
                    <li class="relative group">
                        <a href="{{ $menu->url ?: '#' }}"
                           class="text-sm text-white sm:text-base hover:underline">
                            {{ $menu->name }}
                        </a>

                        @if($menu->children->count())
                            <ul class="absolute left-0 z-50 hidden min-w-[220px] bg-white rounded-md shadow-lg group-hover:block top-full">
                                @foreach($menu->children as $child)
                                    <li>
                                        <a href="{{ $child->url ?: '#' }}"
                                           class="block px-4 py-2 text-sm text-gray-800 hover:bg-gray-100">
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
    </div>
@endif