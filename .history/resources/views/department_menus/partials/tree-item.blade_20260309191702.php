@php
    $children = $menus->where('parent_id', $menu->id)->sortBy('sort_order');
    $hasChildren = $children->count() > 0;

    $leftPadding = match($level) {
        0 => 'pl-0',
        1 => 'pl-8',
        2 => 'pl-16',
        3 => 'pl-24',
        default => 'pl-28'
    };
@endphp

<div class="{{ $leftPadding }}">
    <div class="flex items-center justify-between gap-4 py-2">
        <div class="flex items-center min-w-0 gap-3">
            @if($hasChildren)
                <button type="button"
                        onclick="document.getElementById('children-{{ $menu->id }}').classList.toggle('hidden'); this.querySelector('.minus').classList.toggle('hidden'); this.querySelector('.plus').classList.toggle('hidden');"
                        class="flex items-center justify-center rounded-md w-7 h-7 bg-sky-100 text-sky-500 shrink-0">
                    <span class="minus">−</span>
                    <span class="hidden plus">+</span>
                </button>
            @else
                <span class="flex items-center justify-center rounded-md w-7 h-7 bg-slate-100 text-slate-400 shrink-0">
                    +
                </span>
            @endif

            <div class="truncate">
                <div class="font-medium text-slate-700">{{ $menu->name }}</div>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('department-menus.edit', $menu) }}"
               class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-slate-50 text-sky-500 hover:bg-sky-50">
                ✎
            </a>

            <form action="{{ route('department-menus.destroy', $menu) }}" method="POST"
                  onsubmit="return confirm('Устгах уу?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center justify-center w-10 h-10 text-pink-500 rounded-lg bg-slate-50 hover:bg-pink-50">
                    🗑
                </button>
            </form>

            <span class="inline-flex items-center justify-center min-w-[32px] h-8 px-2 text-xs font-bold text-white bg-sky-500 rounded-full">
                {{ $children->count() }}
            </span>
        </div>
    </div>

    @if($hasChildren)
        <div id="children-{{ $menu->id }}" class="mt-1 space-y-2">
            @foreach($children as $child)
                @include('department_menus.partials.tree-item', [
                    'menu' => $child,
                    'menus' => $menus,
                    'level' => $level + 1
                ])
            @endforeach
        </div>
    @endif
</div>