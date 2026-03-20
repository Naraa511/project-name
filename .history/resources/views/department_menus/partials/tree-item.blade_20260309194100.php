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
    <button type="button"
            onclick="toggleMenu('{{ $menu->id }}')"
            class="flex items-center justify-between w-full py-2 text-left rounded-lg hover:bg-slate-50">
        <div class="flex items-center min-w-0 gap-3">
            <span id="menu-icon-{{ $menu->id }}"
                  class="flex items-center justify-center w-7 h-7 rounded-md {{ $hasChildren ? 'bg-sky-100 text-sky-500' : 'bg-slate-100 text-slate-400' }} shrink-0">
                +
            </span>

            <div class="truncate">
                <div class="font-medium text-slate-700">{{ $menu->name }}</div>
            </div>
        </div>

        <div id="menu-actions-{{ $menu->id }}" class="items-center hidden gap-2 shrink-0">
            <a href="{{ route('department-menus.create', ['department_id' => $menu->department_id, 'parent_id' => $menu->id]) }}"
               onclick="event.stopPropagation()"
               class="inline-flex items-center px-3 py-2 text-xs font-semibold text-white rounded-lg bg-emerald-500 hover:bg-emerald-600">
                Дэд цэс нэмэх
            </a>

            <a href="{{ route('department-menus.edit', $menu) }}"
               onclick="event.stopPropagation()"
               class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-slate-50 text-sky-500 hover:bg-sky-50">
                ✎
            </a>

            <form action="{{ route('department-menus.destroy', $menu) }}"
                  method="POST"
                  onsubmit="event.stopPropagation(); return confirm('Устгах уу?')">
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
    </button>

    @if($hasChildren)
        <div id="menu-children-{{ $menu->id }}" class="hidden mt-1 space-y-2">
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