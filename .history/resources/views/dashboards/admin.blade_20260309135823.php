<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">
           Админ самбар
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <aside class="lg:col-span-3">
                    <div class="p-4 bg-white rounded-lg shadow-sm dark:bg-gray-800">
                        <div class="space-y-2">
                            <a class="block px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700"
                               href="{{ route('admin.schools.index') }}">Сургууль</a>

                           {{-- дараа нь нэмнэ --}}
                            <a class="block px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700" href="{{ route('admin.departments.index') }}">Тэнхим</a>
                            <a class="block px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700" href="{{ route('admin.users.index') }}">Хэрэглэгчид</a>
                            <a class="block px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700" href="{{ route('admin.programs.index') }}">Хөтөлбөрүүд</a>
                            <a class="block px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700" href="{{ route('admin.department-menus.index') }}">Тэнхимийн цэс</a>
                            <!-- {{-- <a href="{{ route('programs.index') }}">Programs</a> --}} -->
                           
                        </div>  
                    </div>
                </aside>

                <main class="lg:col-span-9">
                    <div class="p-6 bg-white rounded-lg shadow-sm dark:bg-gray-800">
                        <div class="text-gray-900 dark:text-gray-100">
                            Тавтай морил, <b>{{ auth()->user()->username ?? auth()->user()->name }}</b>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>