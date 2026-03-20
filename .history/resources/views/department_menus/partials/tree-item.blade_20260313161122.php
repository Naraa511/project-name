@php
    $children = $menus->where('parent_id', $menu->id)->sortBy('sort_order');
    $hasChildren = $children->count() > 0;

    $indent = $level * 22;
@endphp

<div class="relative" style="margin-left: {{ $indent }}px;">

    {{-- vertical guide line --}}
    @if($level > 0)
        <div class="absolute left-[-12px] top-0 h-full border-l border-slate-200"></div>
        <div class="absolute left-[-12px] top-6 w-3 border-t border-slate-200"></div>
    @endif

    <div class="group flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-3 py-2.5 shadow-sm transition hover:border-sky-300 hover:shadow-md">
        
        {{-- left side --}}
        <div class="flex items-center min-w-0 gap-3">
            @if($hasChildren)
                <button type="button"
                        onclick="toggleBlock('menu-children-{{ $menu->id }}', 'menu-icon-{{ $menu->id }}')"
                        class="inline-flex items-center justify-center w-8 h-8 transition border rounded-lg border-sky-200 bg-sky-50 text-sky-600 hover:bg-sky-100 shrink-0">
                    <span id="menu-icon-{{ $menu->id }}" class="text-sm font-bold">+</span>
                </button>
            @else
                <span class="inline-flex items-center justify-center w-8 h-8 border rounded-lg border-slate-200 bg-slate-50 text-slate-400 shrink-0">
                    📄
                </span>
            @endif

            {{-- folder / file icon --}}
            <div class="inline-flex h-9 w-9 items-center justify-center rounded-xl shrink-0
                        {{ $hasChildren ? 'bg-amber-50 text-amber-600' : 'bg-emerald-50 text-emerald-600' }}">
                {!! $hasChildren ? '📁' : '📄' !!}
            </div>

            <div class="min-w-0">
                <div class="text-sm font-semibold truncate text-slate-800">
                    {{ $menu->name }}
                </div>

                <div class="mt-0.5 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                    <span>ID: {{ $menu->id }}</span>

                    @if(!empty($menu->url))
                        <span class="rounded-full bg-slate-100 px-2 py-0.5">
                            {{ $menu->url }}
                        </span>
                    @endif

                    <span class="rounded-full bg-sky-50 px-2 py-0.5 text-sky-600">
                        level {{ $level }}
                    </span>
                </div>
            </div>
        </div>

        {{-- right side --}}
        <div class="flex items-center gap-2 shrink-0">
            <span class="inline-flex items-center justify-center min-w-[34px] h-8 rounded-full bg-slate-100 px-2 text-xs font-bold text-slate-600">
                {{ $children->count() }}
            </span>

            <a href="{{ route('department-menus.edit', $menu) }}"
               class="inline-flex items-center justify-center transition bg-white border rounded-lg h-9 w-9 border-slate-200 text-sky-600 hover:border-sky-300 hover:bg-sky-50"
               title="Засах">
                ✎
            </a>

            <form action="{{ route('department-menus.destroy', $menu) }}"
                  method="POST"
                  onsubmit="return confirm('Устгах уу?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center justify-center transition bg-white border rounded-lg h-9 w-9 border-slate-200 text-rose-500 hover:border-rose-300 hover:bg-rose-50"
                        title="Устгах">
                    🗑
                </button>
            </form>
        </div>
    </div>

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