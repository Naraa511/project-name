@php
    $children = $menus->where('parent_id', $menu->id)->sortBy('sort_order');
    $hasChildren = $children->count() > 0;

    $indent = $level * 24;
@endphp

<div class="relative" style="margin-left: {{ $indent }}px;">

    {{-- tree line --}}
    @if($level > 0)
        <div class="absolute left-[-14px] top-0 h-full border-l border-slate-200"></div>
        <div class="absolute left-[-14px] top-6 w-3 border-t border-slate-200"></div>
    @endif

    <div class="flex items-center justify-between gap-3 px-4 py-2 transition bg-white border rounded-lg hover:border-sky-300">

        {{-- left side --}}
        <div class="flex items-center min-w-0 gap-3">

            {{-- expand button --}}
            @if($hasChildren)
                <button type="button"
                        onclick="toggleBlock('menu-children-{{ $menu->id }}','menu-icon-{{ $menu->id }}')"
                        class="flex items-center justify-center text-sm font-bold transition border rounded-md w-7 h-7 text-sky-600 border-sky-200 bg-sky-50 hover:bg-sky-100">
                    <span id="menu-icon-{{ $menu->id }}">+</span>
                </button>
            @else
                <span class="w-7 h-7"></span>
            @endif

            {{-- menu name --}}
            <div class="truncate">
                <div class="text-sm font-semibold text-slate-800">
                    {{ $menu->name }}
                </div>

                @if($menu->url)
                    <div class="text-xs text-slate-400">
                        {{ $menu->url }}
                    </div>
                @endif
            </div>
        </div>

        {{-- right side --}}
        <div class="flex items-center gap-2">

            {{-- children count --}}
            <span class="inline-flex items-center justify-center min-w-[30px] h-7 px-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-full">
                {{ $children->count() }}
            </span>

            {{-- edit --}}
            <a href="{{ route('department-menus.edit', $menu) }}"
               class="flex items-center justify-center w-8 h-8 transition border rounded-md text-sky-600 border-slate-200 hover:bg-sky-50">
                ✎
            </a>

            {{-- delete --}}
            <form action="{{ route('department-menus.destroy', $menu) }}"
                  method="POST"
                  onsubmit="return confirm('Устгах уу?')">
                @csrf
                @method('DELETE')

                <button type="submit"
                        class="flex items-center justify-center w-8 h-8 transition border rounded-md text-rose-500 border-slate-200 hover:bg-rose-50">
                    ×
                </button>
            </form>

        </div>
    </div>

    {{-- children --}}
    @if($hasChildren)
        <div id="menu-children-{{ $menu->id }}" class="hidden mt-2 space-y-2">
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
<script>
function toggleBlock(contentId, iconId)
{
    const block = document.getElementById(contentId);
    const icon = document.getElementById(iconId);

    block.classList.toggle("hidden");

    if(block.classList.contains("hidden")){
        icon.textContent = "+";
    } else {
        icon.textContent = "−";
    }
}
</script>