<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">
                Сургууль
            </h2>

            <a href="{{ route('admin.schools.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                Сургууль нэмэх
            </a>
        </div>
    </x-slot>

    <div class="py-8" x-data="{ open:false, deleteUrl:'', schoolName:'' }">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="p-4 mb-4 text-sm text-green-800 bg-green-100 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden bg-white border border-gray-200 shadow-sm dark:bg-gray-800 dark:border-gray-700 sm:rounded-xl">
                <div class="p-6">

                    @if($schools->count())
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-200 dark:border-gray-700">
                                        <th class="px-4 py-3 font-semibold text-left text-gray-700 dark:text-gray-200">
                                            Нэр
                                        </th>
                                        <th class="w-56 px-4 py-3 font-semibold text-left text-gray-700 dark:text-gray-200">
                                            Үйлдлүүд
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($schools as $school)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                                            <td class="px-4 py-4 text-gray-900 dark:text-gray-100">
                                                {{ $school->name }}
                                            </td>
                                            <td class="px-4 py-4">
                                                <div class="flex flex-wrap gap-2">
                                                    <a href="{{ route('admin.schools.edit', $school) }}"
                                                       class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-800 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-100 dark:hover:bg-gray-600">
                                                        Засах
                                                    </a>

                                                    <button type="button"
                                                            class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700"
                                                            @click="
                                                                open = true;
                                                                deleteUrl = '{{ route('admin.schools.destroy', $school) }}';
                                                                schoolName = '{{ addslashes($school->name) }}';
                                                            ">
                                                        Устгах
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6">
                            {{ $schools->links() }}
                        </div>
                    @else
                        <div class="py-12 text-center">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                                Сургууль алга байна
                            </h3>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                Одоогоор бүртгэлтэй сургууль байхгүй байна.
                            </p>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        <!-- Modal -->
        <div x-show="open"
             x-transition
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             style="display: none;">

            <!-- Backdrop -->
            <div class="absolute inset-0 bg-black/50" @click="open = false"></div>

            <!-- Modal box -->
            <div class="relative z-10 w-full max-w-md p-6 bg-white shadow-xl rounded-2xl dark:bg-gray-800">
                <div class="flex items-start gap-4">
                    <div class="flex items-center justify-center w-12 h-12 bg-red-100 rounded-full dark:bg-red-900/30">
                        <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 9v3m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.66 18h16.68a1 1 0 00.87-1.5l-7.5-13a1 1 0 00-1.74 0z"/>
                        </svg>
                    </div>

                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            Устгах уу?
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-gray-600 dark:text-gray-300">
                            <span class="font-medium text-gray-900 dark:text-white" x-text="schoolName"></span>
                            сургуулийг устгахдаа итгэлтэй байна уу?
                        </p>

                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                            Энэ үйлдлийг буцаах боломжгүй.
                        </p>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                            @click="open = false">
                        Болих
                    </button>

                    <form :action="deleteUrl" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">
                            Тийм, устга
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>