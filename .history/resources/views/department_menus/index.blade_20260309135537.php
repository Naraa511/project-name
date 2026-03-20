<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Department Menus</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto">
            <a href="{{ route('department-menus.create') }}" class="px-4 py-2 text-white bg-blue-600 rounded">
                Add Menu
            </a>

            @if(session('success'))
                <div class="mt-4 text-green-600">
                    {{ session('success') }}
                </div>
            @endif

            <table class="w-full mt-4 border">
                <thead>
                    <tr>
                        <th class="p-2 border">Name</th>
                        <th class="p-2 border">Department</th>
                        <th class="p-2 border">Parent</th>
                        <th class="p-2 border">Order</th>
                        <th class="p-2 border">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($menus as $menu)
                        <tr>
                            <td class="p-2 border">{{ $menu->name }}</td>
                            <td class="p-2 border">{{ $menu->department->name }}</td>
                            <td class="p-2 border">{{ $menu->parent?->name }}</td>
                            <td class="p-2 border">{{ $menu->sort_order }}</td>
                            <td class="p-2 border">
                                <a href="{{ route('department-menus.edit', $menu) }}">Edit</a>

                                <form action="{{ route('department-menus.destroy', $menu) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Устгах уу?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>