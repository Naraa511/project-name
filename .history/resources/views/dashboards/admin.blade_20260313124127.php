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
<x-admin-sidebar />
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
                        <div> {{ $slot }}</div>
                         

                    </div>

                </main>

            </div>

        </div>
    </div>
</x-app-layout>