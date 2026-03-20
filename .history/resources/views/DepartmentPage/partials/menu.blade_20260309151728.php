@if(!empty($menus) && count($menus))
    <div class="bg-[#15803d] border-t border-green-600 text-white">
        <div class="px-4 mx-auto max-w-7xl sm:px-6">
            <ul class="flex flex-wrap items-center py-3 gap-x-6 gap-y-2">
                @foreach($menus as $menu)
                    <li class="relative group">
                        <a href="{{ $menu['url'] ?? '#' }}"
                           class="text-sm text-white sm:text-base hover:underline">
                            {{ $menu['name'] ?? '' }}
                        </a>

                        @if(!empty($menu['children']) && count($menu['children']))
                            <ul class="absolute left-0 z-50 hidden min-w-[220px] bg-white rounded-md shadow-lg group-hover:block top-full">
                                @foreach($menu['children'] as $child)
                                    <li>
                                        <a href="{{ $child['url'] ?? '#' }}"
                                           class="block px-4 py-2 text-sm text-gray-800 hover:bg-gray-100">
                                            {{ $child['name'] ?? '' }}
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