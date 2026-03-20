<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Edit Department</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('admin.departments.update', $department) }}">
                        @csrf
                        @method('PUT')

                        <label class="block mb-2 text-sm">School</label>
                        <select name="school_id" class="w-full px-3 py-2 text-black border rounded">
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}" @selected(old('school_id', $department->school_id) == $school->id)>
                                    {{ $school->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('school_id')
                            <div class="mt-2 text-sm text-red-500">{{ $message }}</div>
                        @enderror

                        <label class="block mt-4 mb-2 text-sm">Department Name</label>
                        <input name="name" value="{{ old('name', $department->name) }}"
                               class="w-full px-3 py-2 text-black border rounded" />
                        @error('name')
                            <div class="mt-2 text-sm text-red-500">{{ $message }}</div>
                        @enderror

                        <div class="flex gap-2 mt-4">
                            <button class="px-4 py-2 text-white bg-indigo-600 rounded">Update</button>
                            <a class="px-4 py-2 bg-gray-200 rounded" href="{{ route('admin.departments.index') }}">Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>