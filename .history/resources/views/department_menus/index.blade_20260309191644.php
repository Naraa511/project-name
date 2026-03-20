<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Цэсний бүтэц</h2>
                <div class="mt-1 text-sm text-slate-400">Сургууль → Тэнхим → Цэс</div>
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

            <div class="p-6 bg-white border shadow-sm rounded-2xl border-slate-100">
                <div class="space-y-6">
                    @forelse($schools as $school)
                        <div class="border rounded-2xl border-slate-200">
                            <div class="flex items-center justify-between px-5 py-4 bg-slate-50 rounded-t-2xl">
                                <h3 class="text-xl font-bold text-slate-700">{{ $school->name }}</h3>
                                <span class="text-sm text-slate-400">
                                    {{ $school->departments->count() }} тэнхим
                                </span>
                            </div>

                            <div class="p-5 space-y-5">
                                @forelse($school->departments as $department)
                                    <div class="border rounded-xl border-slate-100">
                                        <div class="flex items-center justify-between px-4 py-3 bg-white rounded-t-xl">
                                            <div>
                                                <h4 class="text-lg font-semibold text-slate-700">
                                                    {{ $department->name }}
                                                </h4>
                                            </div>

                                            <a href="{{ route('department-menus.create', ['department_id' => $department->id]) }}"
                                               class="inline-flex items-center px-4 py-2 text-sm font-medium text-white rounded-lg bg-sky-500 hover:bg-sky-600">
                                                Меню нэмэх
                                            </a>
                                        </div>

                                        <div class="px-4 pb-4">
                                            @php
                                                $menus = $department->departmentMenus;
                                                $rootMenus = $menus->whereNull('parent_id')->sortBy('sort_order');
                                            @endphp

                                            @if($rootMenus->count())
                                                <div class="space-y-3">
                                                    @foreach($rootMenus as $menu)
                                                        @include('department_menus.partials.tree-item', [
                                                            'menu' => $menu,
                                                            'menus' => $menus,
                                                            'level' => 0
                                                        ])
                                                    @endforeach
                                                </div>
                                            @else
                                                <div class="py-4 text-sm text-slate-400">
                                                    Энэ тэнхимд меню алга.
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-sm text-slate-400">
                                        Тэнхим алга.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center text-slate-400">
                            Сургууль алга.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>