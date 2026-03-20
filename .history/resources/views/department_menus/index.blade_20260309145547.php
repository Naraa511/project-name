<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Department Menus</h2>

            <a href="{{ route('department-menus.create') }}"
               class="px-4 py-2 text-white bg-indigo-600 rounded">
                Add Menu
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl px-4 mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="p-3 mb-4 text-green-800 bg-green-100 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden bg-white rounded-lg shadow dark:bg-gray-800">
                <table class="w-full">
                    <thead>
                        <tr class="border-b">
                            <th class="p-3 text-left">Name</th>
                            <th class="p-3 text-left">Department</th>
                            <th class="p-3 text-left">Parent</th>
                            <th class="p-3 text-left">Order</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menus as $menu)
                            <tr class="border-b">
                                <td class="p-3">{{ $menu->name }}</td>
                                <td class="p-3">{{ $menu->department?->name }}</td>
                                <td class="p-3">{{ $menu->parent?->name ?? '-' }}</td>
                                <td class="p-3">{{ $menu->sort_order }}</td>
                                <td class="p-3">{{ $menu->is_active ? 'Active' : 'Inactive' }}</td>
                                <td class="p-3">
                                    <a href="{{ route('department-menus.edit', $menu) }}"
                                       class="text-blue-600">Edit</a>

                                    <form action="{{ route('department-menus.destroy', $menu) }}"
                                          method="POST"
                                          class="inline-block ml-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Устгах уу?')"
                                                class="text-red-600">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-4 text-center text-gray-500">
                                    Menu алга
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>