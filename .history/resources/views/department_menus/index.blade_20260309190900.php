<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Цэсний бүтэц</h2>
                <div class="mt-1 text-sm text-slate-400">Цэс  ·  Бүтэц</div>
            </div>

            <a href="{{ route('department-menus.create') }}"
               class="inline-flex items-center px-5 py-3 text-sm font-semibold text-white transition bg-sky-500 rounded-xl hover:bg-sky-600">
                Цэс нэмэх
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="px-4 py-3 mb-4 text-green-800 bg-green-100 border border-green-200 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="px-4 py-3 mb-4 text-red-800 bg-red-100 border border-red-200 rounded-xl">
                    {{ session('error') }}
                </div>
            @endif

            <div class="p-8 bg-white border shadow-sm rounded-2xl border-slate-100">
                <h3 class="mb-6 text-4xl font-bold text-slate-700">Бүтэц</h3>

                @php
                    $treeMenus = $menus->whereNull('parent_id')->sortBy('sort_order');
                @endphp

                <div class="space-y-4">
                    @forelse($treeMenus as $menu)
                        @include('department_menus.partials.tree-item', [
                            'menu' => $menu,
                            'level' => 0
                        ])
                    @empty
                        <div class="py-10 text-center text-slate-400">
                            Цэс алга
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>