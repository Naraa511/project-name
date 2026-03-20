<ul>
    @foreach($menus as $menu)
        <li>
            <a href="{{ $menu->url ?: '#' }}">{{ $menu->name }}</a>

            @if($menu->children->count())
                <ul style="margin-left: 20px;">
                    @foreach($menu->children as $child)
                        <li>
                            <a href="{{ $child->url ?: '#' }}">{{ $child->name }}</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </li>
    @endforeach
</ul>