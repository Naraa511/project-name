<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Мэдээний төрөл нэмэх</h2>
                <p class="text-sm text-slate-500">Өөрийн тэнхимд шинэ мэдээний төрөл бүртгэнэ.</p>
            </div>

            <a href="{{ route('teacher.news-types.index') }}"
               class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium transition border rounded-xl border-slate-300 text-slate-700 hover:bg-slate-50">
                Буцах
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl px-4 mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                <div class="px-6 py-5 border-b bg-slate-50 border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-800">Шинэ төрөл</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Доорх мэдээллийг бөглөж мэдээний төрлийг нэмнэ.
                    </p>
                </div>

                <form action="{{ route('teacher.news-types.store') }}" method="POST" class="p-6 space-y-6">
                    @csrf

                    <div class="p-4 border rounded-2xl border-slate-200 bg-slate-50">
                        <label class="block mb-2 text-sm font-medium text-slate-700">
                            Тэнхим
                        </label>
                        <input
                            type="text"
                            value="{{ $department->name }}"
                            readonly
                            class="w-full px-4 py-3 border rounded-2xl bg-slate-100 border-slate-300 text-slate-700"
                        >
                    </div>

                    <div>
                        <label for="name" class="block mb-2 text-sm font-medium text-slate-700">
                            Төрлийн нэр
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Жишээ: Зарлал, Онцлох мэдээ, Арга хэмжээ"
                            class="w-full px-4 py-3 border rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500"
                        >
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-3 pt-4 border-t sm:flex-row border-slate-200">
                        <a href="{{ route('teacher.news-types.index') }}"
                           class="inline-flex items-center justify-center w-full px-4 py-3 text-sm font-medium transition border rounded-2xl border-slate-300 text-slate-700 hover:bg-slate-50 sm:w-auto">
                            Цуцлах
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center w-full px-5 py-3 text-sm font-medium text-white transition rounded-2xl bg-sky-600 hover:bg-sky-700 sm:w-auto"
                        >
                            Хадгалах
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>