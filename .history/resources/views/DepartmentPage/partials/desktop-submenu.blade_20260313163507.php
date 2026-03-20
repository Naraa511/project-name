<ul class="min-w-[260px] overflow-visible rounded-2xl border border-slate-200/70 bg-white/95 shadow-[0_18px_45px_rgba(15,23,42,0.18)] backdrop-blur-xl">
    @foreach($children as $child)
        @php $active = menu_is_active($child); @endphp

        <li class="relative group/sub">
            <a href="{{ $child->url ?: route('departments.menu.show', [$department, $child->id]) }}"
               class="flex items-center justify-between gap-3 px-4 py-3.5 text-sm font-medium transition
                      {{ $active
                        ? 'bg-emerald-50 text-emerald-700'
                        : 'text-slate-700 hover:bg-slate-50 hover:text-emerald-700' }}">
                <span>{{ $child->name }}</span>

                @if($child->childrenRecursive->count())
                    <svg class="w-4 h-4 transition text-slate-400 group-hover/sub:text-emerald-600"
                         viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                              d="M7.21 14.77a.75.75 0 010-1.06L10.94 10 7.21 6.29a.75.75 0 111.06-1.06l4.25 4.25a.75.75 0 010 1.06l-4.25 4.25a.75.75 0 01-1.06 0z"
                              clip-rule="evenodd" />
                    </svg>
                @endif
            </a>

            @if($child->childrenRecursive->count())
                <div class="absolute top-0 z-50 hidden pl-3 left-full group-hover/sub:block">
                    @include('DepartmentPage.partials.desktop-submenu', [
                        'children' => $child->childrenRecursive,
                        'level' => $level + 1,
                        'department' => $department
                    ])
                </div>
            @endif
        </li>
    @endforeach
</ul>