<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-100">
                Сургууль
            </h2>

            <a href="{{ route('admin.schools.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white transition bg-indigo-600 rounded-lg shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Сургууль нэмэх
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="p-4 mb-4 text-sm font-medium text-green-800 border border-green-200 rounded-lg bg-green-50 dark:bg-green-900/20 dark:text-green-200 dark:border-green-800">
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
                                        <th class="px-4 py-3 font-semibold tracking-wide text-left text-gray-700 dark:text-gray-200">
                                            Нэр
                                        </th>
                                        <th class="px-4 py-3 font-semibold tracking-wide text-left text-gray-700 dark:text-gray-200 w-60">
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
                                                       class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-800 transition bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-100 dark:hover:bg-gray-600">
                                                        Засах
                                                    </a>

                                                    <form method="POST"
                                                          action="{{ route('admin.schools.destroy', $school) }}"
                                                          onsubmit="return confirm('Та {{ $school->name }} сургуулийг устгахдаа итгэлтэй байна уу?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white transition bg-red-600 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                                            Устгах
                                                        </button>
                                                    </form>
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

                            <div class="mt-5">
                                <a href="{{ route('admin.schools.create') }}"
                                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                                    Анхны сургууль нэмэх
                                </a>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>