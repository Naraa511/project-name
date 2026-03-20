<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Цэсний бүтэц</h2>
                <div class="mt-1 text-sm text-slate-400">Сургууль → Тэнхим → Меню → Дэд цэс</div>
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
                <div class="space-y-4">
                    @forelse($schools as $school)
                        <div class="overflow-hidden border rounded-2xl border-slate-200">
                            <button type="button"
                                    onclick="toggleBlock('school-{{ $school->id }}', 'school-icon-{{ $school->id }}')"
                                    class="flex items-center justify-between w-full px-5 py-4 text-left transition bg-slate-50 hover:bg-slate-100">
                                <div class="flex items-center gap-3">
                                    <span id="school-icon-{{ $school->id }}"
                                          class="inline-flex items-center justify-center w-8 h-8 font-bold rounded-lg bg-sky-100 text-sky-600">
                                        +
                                    </span>
                                    <div>
                                        <div class="text-xl font-bold text-slate-700">
                                            {{ $school->name }}
                                        </div>
                                        <div class="text-sm text-slate-400">
                                            {{ $school->departments->count() }} тэнхим
                                        </div>
                                    </div>
                                </div>
                            </button>

                            <div id="school-{{ $school->id }}" class="hidden px-5 py-4 bg-white border-t border-slate-100">
                                <div class="space-y-3">
                                    @forelse($school->departments as $department)
                                        @php
                                            $menus = $department->departmentMenus;
                                            $rootMenus = $menus->whereNull('parent_id')->sortBy('sort_order');
                                        @endphp

                                        <div class="overflow-hidden border rounded-xl border-slate-200">
                                            <button type="button"
                                                    onclick="toggleDepartment('{{ $department->id }}')"
                                                    class="flex items-center justify-between w-full px-4 py-3 text-left transition bg-white hover:bg-slate-50">
                                                <div class="flex items-center gap-3">
                                                    <span id="department-icon-{{ $department->id }}"
                                                          class="inline-flex items-center justify-center font-bold rounded-md w-7 h-7 bg-slate-100 text-slate-500">
                                                        +
                                                    </span>
                                                    <div>
                                                        <div class="text-lg font-semibold text-slate-700">
                                                            {{ $department->name }}
                                                        </div>
                                                        <div class="text-sm text-slate-400">
                                                            {{ $rootMenus->count() }} menu
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="department-actions-{{ $department->id }}" class="hidden shrink-0">
                                                    <a href="{{ route('department-menus.create', ['department_id' => $department->id]) }}"
                                                       onclick="event.stopPropagation()"
                                                       class="inline-flex items-center px-4 py-2 text-sm font-medium text-white rounded-lg bg-sky-500 hover:bg-sky-600">
                                                        Меню нэмэх
                                                    </a>
                                                </div>
                                            </button>

                                            <div id="department-{{ $department->id }}" class="hidden px-4 pb-4 bg-white border-t border-slate-100">
                                                @if($rootMenus->count())
                                                    <div class="pt-3 space-y-3">
                                                        @foreach($rootMenus as $menu)
                                                            @include('department_menus.partials.tree-item', [
                                                                'menu' => $menu,
                                                                'menus' => $menus,
                                                                'level' => 0
                                                            ])
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <div class="pt-3 text-sm text-slate-400">
                                                        Энэ тэнхимд menu алга.
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-sm text-slate-400">
                                            Энэ сургуульд тэнхим алга.
                                        </div>
                                    @endforelse
                                </div>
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

    <script>
        function toggleBlock(contentId, iconId) {
            const content = document.getElementById(contentId);
            const icon = document.getElementById(iconId);

            if (!content || !icon) return;

            content.classList.toggle('hidden');
            icon.textContent = content.classList.contains('hidden') ? '+' : '−';
        }

        function toggleDepartment(id) {
            const content = document.getElementById('department-' + id);
            const icon = document.getElementById('department-icon-' + id);
            const actions = document.getElementById('department-actions-' + id);

            if (!content || !icon || !actions) return;

            content.classList.toggle('hidden');
            actions.classList.toggle('hidden');
            icon.textContent = content.classList.contains('hidden') ? '+' : '−';
        }

        function toggleMenu(id) {
            const content = document.getElementById('menu-children-' + id);
            const icon = document.getElementById('menu-icon-' + id);
            const actions = document.getElementById('menu-actions-' + id);

            if (actions) {
                actions.classList.toggle('hidden');
            }

            if (content && icon) {
                content.classList.toggle('hidden');
                icon.textContent = content.classList.contains('hidden') ? '+' : '−';
            } else if (icon) {
                icon.textContent = icon.textContent === '+' ? '−' : '+';
            }
        }
    </script>
</x-app-layout>