<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-slate-800">
                    Цэсний бүтэц
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Сургууль → Тэнхим → Тэнхимийн цэсийн бүтцийг удирдах хэсэг
                </p>
            </div>

            <a href="{{ route('department-menus.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 text-sm font-semibold text-white transition-all duration-200 shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600 hover:shadow-md">
                <span class="text-base">＋</span>
                <span>Цэс нэмэх</span>
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen py-10 bg-slate-50/70">
        <div class="max-w-[1600px] px-4 mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

                {{-- Sidebar --}}
                <aside class="lg:col-span-3 xl:col-span-2">
                    <x-admin-sidebar />
                </aside>

                {{-- Main content --}}
                <section class="space-y-6 lg:col-span-9 xl:col-span-10">

                    {{-- Top intro card --}}
                    <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                        <div class="p-6 bg-gradient-to-r from-slate-50 to-white">
                            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-slate-800">
                                        Цэсний бүтэц
                                    </h3>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Сургууль, тэнхим болон тэнхимийн цэсүүдийг нээж харах, шинэ цэс нэмэх, бүтэц хянах боломжтой.
                                    </p>
                                </div>

                                <div class="flex items-center gap-3">
                                    <div class="px-4 py-2 text-sm border rounded-2xl bg-slate-50 border-slate-200 text-slate-600">
                                        Нийт сургууль: <span class="font-semibold text-slate-800">{{ $schools->count() }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Alerts --}}
                    @if(session('success'))
                        <div class="flex items-start gap-3 p-4 border shadow-sm border-emerald-200 bg-emerald-50 rounded-2xl">
                            <div class="flex items-center justify-center w-8 h-8 text-sm font-bold rounded-full bg-emerald-100 text-emerald-700">
                                ✓
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-emerald-800">Амжилттай</p>
                                <p class="text-sm text-emerald-700">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="flex items-start gap-3 p-4 border shadow-sm border-rose-200 bg-rose-50 rounded-2xl">
                            <div class="flex items-center justify-center w-8 h-8 text-sm font-bold rounded-full bg-rose-100 text-rose-700">
                                !
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-rose-800">Алдаа</p>
                                <p class="text-sm text-rose-700">{{ session('error') }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- Tree content --}}
                    <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                        <div class="p-6 border-b bg-slate-50/80 border-slate-100">
                            <h3 class="text-base font-semibold text-slate-800">Сургуулиудын бүтэц</h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Сургууль дээр дарж тэнхимүүдийг, тэнхим дээр дарж цэснүүдийг харна.
                            </p>
                        </div>

                        <div class="p-5 sm:p-6">
                            <div class="space-y-5">
                                @forelse($schools as $school)
                                    <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                                        {{-- School header --}}
                                        <button type="button"
                                                onclick="toggleBlock('school-{{ $school->id }}', 'school-icon-{{ $school->id }}')"
                                                class="flex items-center justify-between w-full px-6 py-5 text-left transition-all duration-200 bg-gradient-to-r from-sky-50 to-white hover:from-sky-100 hover:to-slate-50">
                                            <div class="flex items-center gap-4">
                                                <span id="school-icon-{{ $school->id }}"
                                                      class="inline-flex items-center justify-center w-10 h-10 text-lg font-bold shadow-sm rounded-2xl bg-sky-100 text-sky-600">
                                                    +
                                                </span>

                                                <div>
                                                    <div class="text-xl font-bold text-slate-800">
                                                        {{ $school->name }}
                                                    </div>
                                                    <div class="mt-1 text-sm text-slate-500">
                                                        {{ $school->departments->count() }} тэнхим
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="items-center hidden gap-2 md:flex">
                                                <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-sky-100 text-sky-700">
                                                    Сургууль
                                                </span>
                                            </div>
                                        </button>

                                        {{-- School body --}}
                                        <div id="school-{{ $school->id }}" class="hidden px-5 py-5 bg-white border-t border-slate-100">
                                            @forelse($school->departments as $department)
                                                <div class="mb-4 overflow-hidden border rounded-2xl border-slate-200 bg-slate-50/50 last:mb-0">
                                                    {{-- Department header --}}
                                                    <button type="button"
                                                            onclick="toggleBlock('department-{{ $department->id }}', 'department-icon-{{ $department->id }}')"
                                                            class="flex items-center justify-between w-full px-5 py-4 text-left transition hover:bg-slate-100/70">
                                                        <div class="flex items-center gap-3">
                                                            <span id="department-icon-{{ $department->id }}"
                                                                  class="inline-flex items-center justify-center w-8 h-8 font-bold bg-white border rounded-xl border-slate-200 text-slate-500">
                                                                +
                                                            </span>

                                                            <div>
                                                                <div class="text-lg font-semibold text-slate-800">
                                                                    {{ $department->name }}
                                                                </div>
                                                                <div class="mt-1 text-sm text-slate-500">
                                                                    {{ $department->departmentMenus->whereNull('parent_id')->count() }} үндсэн цэс
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <a href="{{ route('department-menus.create', ['department_id' => $department->id]) }}"
                                                           onclick="event.stopPropagation()"
                                                           class="inline-flex items-center px-4 py-2 text-sm font-medium text-white transition shadow-sm rounded-xl bg-sky-500 hover:bg-sky-600">
                                                            Цэс нэмэх
                                                        </a>
                                                    </button>

                                                    {{-- Department body --}}
                                                    <div id="department-{{ $department->id }}" class="hidden px-5 pb-5 bg-white border-t border-slate-100">
                                                        @php
                                                            $menus = $department->departmentMenus;
                                                            $rootMenus = $menus->whereNull('parent_id')->sortBy('sort_order');
                                                        @endphp

                                                        @if($rootMenus->count())
                                                            <div class="pt-4 space-y-3">
                                                                @foreach($rootMenus as $menu)
                                                                    <div class="p-3 border bg-slate-50 border-slate-200 rounded-2xl">
                                                                        @include('department_menus.partials.tree-item', [
                                                                            'menu' => $menu,
                                                                            'menus' => $menus,
                                                                            'level' => 0
                                                                        ])
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <div class="pt-4">
                                                                <div class="flex items-center gap-3 px-4 py-4 border border-dashed rounded-2xl bg-slate-50 border-slate-200">
                                                                    <div class="flex items-center justify-center w-10 h-10 rounded-full bg-slate-100 text-slate-400">
                                                                        ≡
                                                                    </div>
                                                                    <div>
                                                                        <p class="text-sm font-medium text-slate-600">
                                                                            Энэ тэнхимд цэс алга
                                                                        </p>
                                                                        <p class="text-xs text-slate-400">
                                                                            Шинэ цэс нэмээд бүтцийг үүсгэнэ үү.
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="flex items-center gap-3 px-4 py-5 border border-dashed rounded-2xl bg-slate-50 border-slate-200">
                                                    <div class="flex items-center justify-center w-10 h-10 rounded-full bg-slate-100 text-slate-400">
                                                        ⊘
                                                    </div>
                                                    <div>
                                                        <p class="text-sm font-medium text-slate-600">
                                                            Энэ сургуульд тэнхим алга
                                                        </p>
                                                        <p class="text-xs text-slate-400">
                                                            Эхлээд тэнхим үүсгэсний дараа цэс нэмэх боломжтой.
                                                        </p>
                                                    </div>
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                @empty
                                    <div class="py-16 text-center border border-dashed rounded-3xl bg-slate-50 border-slate-200">
                                        <div class="flex items-center justify-center w-16 h-16 mx-auto rounded-full bg-slate-100 text-slate-400">
                                            ⌂
                                        </div>
                                        <p class="mt-4 text-base font-semibold text-slate-700">
                                            Сургууль алга
                                        </p>
                                        <p class="mt-1 text-sm text-slate-500">
                                            Эхлээд сургууль болон тэнхимийн мэдээллээ бүртгэнэ үү.
                                        </p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </section>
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
    </script>
</x-app-layout>