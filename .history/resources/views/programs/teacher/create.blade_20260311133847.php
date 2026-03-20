<x-app-layout>
    @php
        $fieldClass = 'w-full px-4 py-3 text-sm text-slate-900 transition bg-white border rounded-2xl placeholder-slate-400 focus:ring-4';
        $normalFieldClass = $fieldClass . ' border-slate-200 focus:border-sky-500 focus:ring-sky-100';
        $errorFieldClass = $fieldClass . ' border-red-300 focus:border-red-500 focus:ring-red-100';
        $labelClass = 'block mb-2 text-sm font-semibold text-slate-700';
        $errorClass = 'mt-2 text-sm text-red-600';
        $buttonSecondaryClass = 'inline-flex items-center justify-center px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50';
        $buttonPrimaryClass = 'inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600';
    @endphp
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Хөтөлбөр нэмэх</h2>
            </div>

            <a href="{{ route('teacher.programs.index') }}" class="{{ $buttonSecondaryClass }}">
                Буцах
            </a>
        </div>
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