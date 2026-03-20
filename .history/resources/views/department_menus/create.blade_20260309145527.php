<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Department Menu нэмэх</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl px-4 mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
                <form method="POST" action="{{ route('department-menus.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block mb-1 text-sm font-medium">Menu нэр</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="w-full px-3 py-2 text-black border rounded">
                        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    @if(auth()->user()->role?->name === 'admin')
                        <div>
                            <label class="block mb-1 text-sm font-medium">Department</label>
                            <select name="department_id" class="w-full px-3 py-2 text-black border rounded">
                                <option value="">-- сонгох --</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('department_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    @else
                        <input type="hidden" name="department_id" value="{{ auth()->user()->department_id }}">
                    @endif

                    <div>
                        <label class="block mb-1 text-sm font-medium">Parent menu</label>
                        <select name="parent_id" class="w-full px-3 py-2 text-black border rounded">
                            <option value="">-- үндсэн menu --</option>
                            @foreach($parents as $parent)
                                <option value="{{ $parent->id }}" @selected(old('parent_id') == $parent->id)>
                                    {{ $parent->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('parent_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-medium">Дараалал</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}"
                               class="w-full px-3 py-2 text-black border rounded">
                        @error('sort_order') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" id="is_active"
                               @checked(old('is_active', true))>
                        <label for="is_active">Идэвхтэй</label>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                class="px-4 py-2 text-white bg-indigo-600 rounded hover:bg-indigo-700">
                            Хадгалах
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>