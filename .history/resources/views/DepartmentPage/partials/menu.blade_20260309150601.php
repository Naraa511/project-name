<ul class="space-y-2">
    @foreach($menus as $menu)
        <li>
            <a href="#" class="font-semibold text-blue-600">
                {{ $menu->name }}
            </a>

            @if($menu->children->count())
                <ul class="pl-6 mt-2 space-y-1">
                    @foreach($menu->children as $child)
                        <li>
                            <a href="#" class="text-gray-700">
                                {{ $child->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </li>
    @endforeach
</ul>