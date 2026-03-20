<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Хөтөлбөр нэмэх</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl px-4 mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white rounded-lg shadow-sm dark:bg-gray-800">
                <div class="p-3 mb-4 text-gray-700 rounded bg-gray-50 dark:bg-gray-700 dark:text-gray-100">
                    Сургууль: <b>{{ $department->school?->name }}</b> |
                    Хөтөлбөр: <b>{{ $department->name }}</b>
                </div>

                <form method="POST" action="{{ route('teacher.programs.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block mb-1 text-sm">Боловсролын зэрэг</label>
                        <select name="degree_types_id" class="w-full px-3 py-2 text-black border rounded">
                            @foreach($degreeTypes as $d)
                                <option value="{{ $d->id }}" @selected(old('degree_types_id') == $d->id)>{{ $d->name }}</option>
                            @endforeach
                        </select>
                        @error('degree_types_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Хөтөлбөрийн нэр</label>
                        <input name="name" value="{{ old('name') }}" class="w-full px-3 py-2 text-black border rounded">
                        @error('name') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Тайлбар</label>
                        <textarea name="description" class="w-full px-3 py-2 text-black border rounded" rows="4">{{ old('description') }}</textarea>
                        @error('description') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div class="flex gap-2">
                        <button class="px-4 py-2 text-white bg-indigo-600 rounded">Хадгалах</button>
                        <a class="px-4 py-2 bg-gray-200 rounded" href="{{ route('teacher.programs.index') }}">Буцах</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>