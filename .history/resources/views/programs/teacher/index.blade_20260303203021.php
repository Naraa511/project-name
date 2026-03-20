<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">My Programs</h2>
            <a class="px-4 py-2 text-white bg-indigo-600 rounded" href="{{ route('teacher.programs.create') }}">
                Add Program
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl px-4 mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="p-3 mb-4 text-green-800 bg-green-100 rounded">{{ session('success') }}</div>
            @endif

            <div class="p-6 bg-white rounded-lg shadow-sm dark:bg-gray-800">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-600 dark:text-gray-300">
                        <tr class="border-b dark:border-gray-700">
                            <th class="py-2 pr-4">Name</th>
                            <th class="py-2 pr-4">Degree</th>
                            <th class="py-2 pr-4">Created</th>
                            <th class="py-2 pr-4">Actions</th>
                        </tr>
                        </thead>
                        <tbody class="text-gray-900 dark:text-gray-100">
                        @foreach($programs as $p)
                            <tr class="border-b border-gray-100 dark:border-gray-700">
                                <td class="py-2 pr-4 font-medium">{{ $p->name }}</td>
                                <td class="py-2 pr-4">{{ $p->degreeType?->name ?? '—' }}</td>
                                <td class="py-2 pr-4">{{ $p->created_at?->format('Y-m-d') }}</td>

                            </tr>
                                <td class="py-3">
                                            <div class="flex gap-2">
                                                @can('update', $p)
                                                    <a class="px-3 py-1 bg-gray-200 rounded"
                                                    href="{{ route('teacher.programs.edit', $p) }}">Edit</a>
                                                @endcan
                                                <form method="POST" action="{{ route('programs.destroy', $p) }}">
                                                    @csrf @method('DELETE')
                                                    <button class="px-3 py-1 text-white bg-red-600 rounded"
                                                            onclick="return confirm('Delete?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                </td>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $programs->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>