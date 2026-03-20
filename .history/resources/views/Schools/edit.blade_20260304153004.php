<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Сургууль засах</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('admin.schools.update', $school) }}">
                        @csrf
                        @method('PUT')

                        <label class="block mb-2 text-sm">Нэр</label>
                        <input name="name" value="{{ old('name', $school->name) }}"
                               class="w-full px-3 py-2 text-black border rounded" />

                        @error('name')
                            <div class="mt-2 text-sm text-red-500">{{ $message }}</div>
                        @enderror

                        <div class="flex gap-2 mt-4">
                            <button class="px-4 py-2 text-white bg-indigo-600 rounded">Хадгалах</button>
                            <a class="px-4 py-2 bg-gray-200 rounded" href="{{ route('admin.schools.index') }}">Буцах</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>