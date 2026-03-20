<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
                Админ самбар
            </h2>

            <span class="text-sm text-gray-500">
                Системийн удирдлага
            </span>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 dark:bg-gray-900">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

                {{-- SIDEBAR --}}
                <aside class="lg:col-span-3">
                    <div class="overflow-hidden bg-white border shadow-lg dark:bg-gray-800 rounded-xl border-gray-200/50">
                        <div class="px-5 py-4 border-b bg-slate-50 border-slate-100">
                            <h3 class="text-sm font-semibold tracking-wide uppercase text-slate-500">
                                Цэс
                            </h3>
                        </div>
                        <nav class="p-3 space-y-2">

                            <a href="{{ route('admin.schools.index') }}"
                               class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                               
                                <span>Сургууль</span>
                            </a>

                            <a href="{{ route('admin.departments.index') }}"
                               class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                            
                                <span>Тэнхим</span>
                            </a>

                            <a href="{{ route('admin.users.index') }}"
                               class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                
                                <span>Хэрэглэгчид</span>
                            </a>

                            <a href="{{ route('admin.programs.index') }}"
                               class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                
                                <span>Хөтөлбөрүүд</span>
                            </a>

                            <a href="{{ route('department-menus.index') }}"
                               class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                
                                <span>Тэнхимийн цэс</span>
                            </a>

                        </nav>

                    </div>
                </aside>

                {{-- MAIN CONTENT --}}
                <main class="lg:col-span-9">

                    <div class="grid gap-6">

                        <div class="overflow-hidden shadow-sm rounded-3xl bg-gradient-to-br from-sky-500 to-cyan-500">
                            <div class="p-8">
                                <p class="text-sm font-medium text-white/80">Тавтай морил</p>
                                <h3 class="mt-2 text-2xl font-bold text-white">
                                    {{ auth()->user()->username ?? auth()->user()->name }}
                                </h3>
                                <p class="mt-3 text-sm leading-6 text-white/90">
                                    Энэ хэсгээс та өөрийн тэнхимийн хөтөлбөрүүд болон цэсийн мэдээллийг удирдах боломжтой.
                                </p>
                            </div>
                        </div>

                    </div>

                </main>

            </div>

        </div>
    </div>
</x-app-layout>