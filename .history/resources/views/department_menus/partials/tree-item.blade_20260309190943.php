@php
    $children = $menus->where('parent_id', $menu->id)->sortBy('sort_order');
    $hasChildren = $children->count() > 0;

    $leftPadding = match($level) {
        0 => 'pl-0',
        1 => 'pl-10',
        2 => 'pl-20',
        3 => 'pl-28',
        default => 'pl-32'
    };
@endphp

<div class="{{ $leftPadding }}">
    <div class="flex items-center justify-between gap-4 py-1">
        <div class="flex items-center min-w-0 gap-4">
            @if($hasChildren)
                <button type="button"
                        onclick="document.getElementById('children-{{ $menu->id }}').classList.toggle('hidden'); this.querySelector('.minus').classList.toggle('hidden'); this.querySelector('.plus').classList.toggle('hidden');"
                        class="flex items-center justify-center rounded-md w-7 h-7 text-sky-500 bg-sky-100 shrink-0">
                    <span class="text-lg leading-none minus">−</span>
                    <span class="hidden text-lg leading-none plus">+</span>
                </button>
            @else
                <span class="flex items-center justify-center rounded-md w-7 h-7 text-slate-400 bg-slate-100 shrink-0">
                    +
                </span>
            @endif

            <div class="min-w-0">
                <div class="text-[18px] font-semibold text-slate-600 truncate">
                    {{ $menu->name }}
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('department-menus.edit', $menu) }}"
               class="inline-flex items-center justify-center h-10 transition w-14 text-sky-500 rounded-xl bg-slate-50 hover:bg-sky-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M16.862 4.487a2.1 2.1 0 113 2.97L8.5 18.82l-4 1 1-4L16.862 4.487z" />
                </svg>
            </a>

            <form action="{{ route('department-menus.destroy', $menu) }}" method="POST"
                  onsubmit="return confirm('Устгах уу?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center justify-center h-10 text-pink-500 transition w-14 rounded-xl bg-slate-50 hover:bg-pink-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M19 7l-1 12a2 2 0 01-2 2H8a2 2 0 01-2-2L5 7m3 0V4a1 1 0 011-1h6a1 1 0 011 1v3m-9 0h10" />
                    </svg>
                </button>
            </form>

            <span class="inline-flex items-center justify-center min-w-[34px] h-[34px] px-2 text-sm font-bold text-white bg-sky-500 rounded-full">
                {{ $children->count() }}
            </span>
        </div>
    </div>

    @if($hasChildren)
        <div id="children-{{ $menu->id }}" class="mt-2 space-y-3">
            @foreach($children as $child)
                @include('department_menus.partials.tree-item', [
                    'menu' => $child,
                    'level' => $level + 1
                ])
            @endforeach
        </div>
    @endif
</div>