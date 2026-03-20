<ul class="min-w-[240px] overflow-hidden bg-white border border-gray-100 rounded-b-xl shadow-xl">
    @foreach($children as $child)
        @php $active = menu_is_active($child); @endphp

        <li class="relative group/sub">
            <a href="{{ $child->url ?: '#' }}"
               class="flex items-center justify-between px-4 py-3 text-sm font-medium transition
                      {{ $active ? 'bg-green-50 text-green-700' : 'text-gray-700 hover:bg-gray-50 hover:text-green-700' }}">
                <span>{{ $child->name }}</span>

                @if($child->childrenRecursive->count() && $level < 2)
                    <svg class="w-4 h-4 ml-3" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.51 4.25a.75.75 0 010 1.08l-4.51 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                    </svg>
                @endif
            </a>

            @if($child->childrenRecursive->count() && $level < 2)
                <div class="absolute top-0 hidden left-full group-hover/sub:block">
                    @include('DepartmentPage.partials.desktop-submenu', [
                        'children' => $child->childrenRecursive,
                        'level' => $level + 1
                    ])
                </div>
            @endif
        </li>
    @endforeach
</ul>