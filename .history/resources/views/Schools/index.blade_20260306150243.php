<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Сургууль</h2>
            <a href="{{ route('admin.schools.create') }}" class="px-4 py-2 text-white bg-indigo-600 rounded">
                Сургууль нэмэх
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="p-3 mb-4 text-green-800 bg-green-100 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <table class="w-full">
                        <thead>
                        <tr class="text-left">
                            <th class="py-2">Нэр</th>
                            <th class="w-56 py-2">Үйлдлүүд</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($schools as $school)
                            <tr class="border-t border-gray-200/20">
                                <td class="py-2">{{ $school->name }}</td>
                                <td class="flex gap-2 py-2">
                                    <a class="px-3 py-1 bg-gray-200 rounded" href="{{ route('admin.schools.edit', $school) }}">Засах</a>

                                    <form method="POST" action="{{ route('admin.schools.destroy', $school) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-1 text-white bg-red-600 rounded"
                                                onclick="return if(confirm('Устгах уу?')) { 'устгах'} else { 'буцах' }">
                                            Устгах
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $schools->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>