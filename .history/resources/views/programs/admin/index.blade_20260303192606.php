<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold">Programs</h2>
            <a class="px-4 py-2 text-white bg-indigo-600 rounded" href="{{ route('programs.create') }}">
                Add Program
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="p-3 mb-4 text-green-800 bg-green-100 rounded">{{ session('success') }}</div>
            @endif

            <div class="p-4 bg-white rounded-lg shadow-sm dark:bg-gray-800 sm:p-6">
                <form method="GET" class="grid grid-cols-1 gap-3 mb-4 sm:grid-cols-4">
                    <input name="q" value="{{ $q }}" placeholder="Search program..."
                           class="w-full px-3 py-2 text-black border rounded" />

                    <select name="school_id" class="w-full px-3 py-2 text-black border rounded">
                        <option value="">All schools</option>
                        @foreach($schools as $s)
                            <option value="{{ $s->id }}" @selected((string)$schoolId === (string)$s->id)>{{ $s->name }}</option>
                        @endforeach
                    </select>

                    <select name="department_id" class="w-full px-3 py-2 text-black border rounded">
                        <option value="">All departments</option>
                        @foreach($departments as $d)
                            <option value="{{ $d->id }}" @selected((string)$deptId === (string)$d->id)>{{ $d->name }}</option>
                        @endforeach
                    </select>

                    <div class="flex gap-2">
                        <button class="w-full px-4 py-2 text-white bg-indigo-600 rounded">Apply</button>
                        <a class="w-full px-4 py-2 text-center bg-gray-200 rounded" href="{{ route('programs.index') }}">Reset</a>
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-600 dark:text-gray-300">
                        <tr class="border-b dark:border-gray-700">
                            <th class="py-2 pr-4">Name</th>
                            <th class="py-2 pr-4">School</th>
                            <th class="py-2 pr-4">Department</th>
                            <th class="py-2 pr-4">Degree</th>
                            <th class="w-56 py-2">Actions</th>
                        </tr>
                        </thead>
                        <tbody class="text-gray-900 dark:text-gray-100">
                        @foreach($programs as $p)
                            <tr class="border-b border-gray-100 dark:border-gray-700">
                                <td class="py-2 pr-4 font-medium">{{ $p->name }}</td>
                                <td class="py-2 pr-4">{{ $p->department?->school?->name ?? '—' }}</td>
                                <td class="py-2 pr-4">{{ $p->department?->name ?? '—' }}</td>
                                <td class="py-2 pr-4">{{ $p->degreeType?->name ?? '—' }}</td>
                                <td class="py-2">
                                    <div class="flex gap-2">
                                        <a class="px-3 py-1 bg-gray-200 rounded" href="{{ route('programs.edit', $p) }}">Edit</a>
                                        <form method="POST" action="{{ route('programs.destroy', $p) }}">
                                            @csrf @method('DELETE')
                                            <button class="px-3 py-1 text-white bg-red-600 rounded" onclick="return confirm('Delete?')">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $programs->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>