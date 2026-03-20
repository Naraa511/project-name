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

                        <div class="p-4 text-sm font-semibold text-gray-500 border-b dark:text-gray-300">
                            Navigation
                        </div>

                        <nav class="p-3 space-y-2">

                            <a href="{{ route('admin.schools.index') }}"
                               class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                🎓
                                <span>Сургууль</span>
                            </a>

                            <a href="{{ route('admin.departments.index') }}"
                               class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                🏫
                                <span>Тэнхим</span>
                            </a>

                            <a href="{{ route('admin.users.index') }}"
                               class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                👤
                                <span>Хэрэглэгчид</span>
                            </a>

                            <a href="{{ route('admin.programs.index') }}"
                               class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                📚
                                <span>Хөтөлбөрүүд</span>
                            </a>

                            <a href="{{ route('department-menus.index') }}"
                               class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                📑
                                <span>Тэнхимийн цэс</span>
                            </a>

                        </nav>

                    </div>
                </aside>


                {{-- MAIN CONTENT --}}
                <main class="lg:col-span-9">

                    <div class="grid gap-6">

                        {{-- Welcome card --}}
                        <div class="p-6 text-white shadow-lg bg-gradient-to-r from-indigo-500 to-indigo-700 rounded-xl">

                            <h3 class="text-lg font-semibold">
                                Тавтай морил 👋
                            </h3>

                            <p class="mt-2 text-sm opacity-90">
                                <b>{{ auth()->user()->username ?? auth()->user()->name }}</b>
                                таны админ самбарт.
                            </p>

                        </div>


                        {{-- Dashboard widgets --}}
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

                            <div class="p-6 bg-white shadow rounded-xl dark:bg-gray-800">
                                <div class="text-sm text-gray-500">Сургууль</div>
                                <div class="mt-2 text-2xl font-bold">🏫</div>
                            </div>

                            <div class="p-6 bg-white shadow rounded-xl dark:bg-gray-800">
                                <div class="text-sm text-gray-500">Тэнхим</div>
                                <div class="mt-2 text-2xl font-bold">📚</div>
                            </div>

                            <div class="p-6 bg-white shadow rounded-xl dark:bg-gray-800">
                                <div class="text-sm text-gray-500">Хэрэглэгч</div>
                                <div class="mt-2 text-2xl font-bold">👤</div>
                            </div>

                        </div>

                    </div>

                </main>

            </div>

        </div>
    </div>
</x-app-layout>