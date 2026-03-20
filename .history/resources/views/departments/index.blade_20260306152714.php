<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Тэнхимүүд</h2>
            <a href="{{ route('admin.departments.create') }}" class="px-4 py-2 text-white bg-indigo-600 rounded">
                Тэнхим нэмэх
            </a>
        </div>
    </x-slot>

    <div class="py-8" x-data="{ open:false, deleteUrl:'', departmentName:'' }">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="p-3 mb-4 text-green-800 bg-green-100 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="text-left">
                                    <th class="py-2">Тэнхим</th>
                                    <th class="py-2">Сургууль</th>
                                    <th class="w-56 py-2">Үйлдлүүд</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($departments as $department)
                                    <tr class="border-t border-gray-200/20">
                                        <td class="py-2">{{ $department->name }}</td>
                                        <td class="py-2">{{ $department->school?->name }}</td>
                                        <td class="py-2">
                                            <div class="flex gap-2">
                                                <a class="px-3 py-1 bg-gray-200 rounded"
                                                   href="{{ route('admin.departments.edit', $department) }}">
                                                    Засах
                                                </a>

                                                <button
                                                    type="button"
                                                    class="px-3 py-1 text-white bg-red-600 rounded"
                                                    @click="
                                                        open = true;
                                                        deleteUrl = '{{ route('admin.departments.destroy', $department) }}';
                                                        departmentName = '{{ addslashes($department->name) }}';
                                                    "
                                                >
                                                    Устгах
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $departments->links() }}
                    </div>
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
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Тэнхим устгах уу?
                </h3>

                <p class="mt-3 text-sm leading-6 text-gray-600 dark:text-gray-300">
                    <span class="font-semibold" x-text="departmentName"></span>
                    тэнхимийг устгахдаа итгэлтэй байна уу?
                </p>

                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                    Энэ үйлдлийг буцаах боломжгүй.
                </p>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button"
                            class="px-4 py-2 text-sm bg-gray-200 rounded hover:bg-gray-300 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                            @click="open = false">
                        Болих
                    </button>

                    <form :action="deleteUrl" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 text-sm text-white bg-red-600 rounded hover:bg-red-700">
                            Тийм, устга
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>