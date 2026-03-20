<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Users</h2>
            <a class="px-4 py-2 text-white bg-indigo-600 rounded" href="{{ route('users.create') }}">
                Add User
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="p-3 mb-4 text-green-800 bg-green-100 rounded">{{ session('success') }}</div>
            @endif

            <div class="overflow-hidden bg-white rounded-lg shadow-sm dark:bg-gray-800">
                <div class="p-6">
                    <table class="w-full">
                        <thead class="text-left">
                        <tr>
                            <th class="py-2">Username</th>
                            <th class="py-2">Email</th>
                            <th class="py-2">Сургууль</th>
                            <th class="py-2">Тжэнхим</th>
                            <th class="py-2">Email</th>
                            <th class="py-2">Role</th>
                            <th class="py-2">Status</th>
                            <th class="w-56 py-2">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($users as $u)
                            <tr class="border-t">
                                <td class="py-2">{{ $u->name }}</td>
                                <td class="py-2">{{ $u->email }}</td>
                                <td class="py-2">{{ $u->school?->name }}</td>
                                <td class="py-2">{{ $u->department?->name }}</td>
                                <td class="py-2">{{ $u->role?->name }}</td>
                                <td class="py-2">{{ $u->status }}</td>
                                <td class="flex gap-2 py-2">
                                    <a class="px-3 py-1 bg-gray-200 rounded" href="{{ route('users.edit', $u) }}">Edit</a>

                                    <form method="POST" action="{{ route('users.destroy', $u) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-1 text-white bg-red-600 rounded"
                                                onclick="return confirm('Delete?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">{{ $users->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>