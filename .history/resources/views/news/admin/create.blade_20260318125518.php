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
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Мэдээ нэмэх</h2>
                <p class="text-sm text-slate-500">Шинэ мэдээ бүртгэж, тэнхим болон мэдээний төрөлтэй холбоно.</p>
            </div>

            <a href="{{ route('admin.news.index') }}"
               class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium transition border rounded-xl border-slate-300 text-slate-700 hover:bg-slate-50">
                Буцах
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl px-4 mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
                @csrf                                  
                                                           
                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="space-y-6 lg:col-span-2">
                        <div class="p-6 bg-white border shadow-sm rounded-3xl border-slate-200">
                            <h3 class="mb-5 text-lg font-semibold text-slate-800">Үндсэн мэдээлэл</h3>

                            <div class="space-y-5">
                                <div>
                                    <label for="name" class="block mb-1 text-sm font-medium text-slate-700">Гарчиг</label>
                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        value="{{ old('name') }}"
                                        class="w-full px-4 py-3 border rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500"
                                        placeholder="Мэдээний гарчиг"
                                    >
                                    @error('name')
                                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="content" class="block mb-1 text-sm font-medium text-slate-700">Агуулга</label>
                                    <textarea
                                        id="content"
                                        name="content"
                                        rows="10"
                                        class="w-full px-4 py-3 border rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500"
                                        placeholder="Мэдээний дэлгэрэнгүй агуулга..."
                                    >{{ old('content') }}</textarea>
                                    @error('content')
                                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="p-6 bg-white border shadow-sm rounded-3xl border-slate-200">
                            <h3 class="mb-5 text-lg font-semibold text-slate-800">Зураг</h3>

                            <div>
                                <label for="image" class="block mb-1 text-sm font-medium text-slate-700">Нүүр зураг</label>
                                <input
                                    type="file"
                                    id="image"
                                    name="image"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:font-medium file:text-emerald-700 hover:file:bg-emerald-100"
                                >
                                @error('image')
                                    <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="p-6 bg-white border shadow-sm rounded-3xl border-slate-200">
                            <h3 class="mb-5 text-lg font-semibold text-slate-800">Тохиргоо</h3>

                            <div class="space-y-5">
                                <div>
                                    <label for="department_id" class="block mb-1 text-sm font-medium text-slate-700">Тэнхим</label>
                                    <select
                                        id="department_id"
                                        name="department_id"
                                        class="w-full px-4 py-3 border rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500"
                                    >
                                        <option value="">Сонгох</option>
                                        @foreach($departments as $department)
                                            <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>
                                                {{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('department_id')
                                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="news_type_id" class="block mb-1 text-sm font-medium text-slate-700">Мэдээний төрөл</label>
                                    <select
                                        id="news_type_id"
                                        name="news_type_id"
                                        class="w-full px-4 py-3 border rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500"
                                    >
                                        <option value="">Сонгох</option>
                                        @foreach($newsTypes as $type)
                                            <option
                                                value="{{ $type->id }}"
                                                data-department="{{ $type->department_id }}"
                                                @selected(old('news_type_id') == $type->id)
                                            >
                                                {{ $type->name }} @if($type->department) ({{ $type->department->name }}) @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('news_type_id')
                                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="published_at" class="block mb-1 text-sm font-medium text-slate-700">Нийтлэх огноо</label>
                                    <input
                                        type="datetime-local"
                                        id="published_at"
                                        name="published_at"
                                        value="{{ old('published_at') }}"
                                        class="w-full px-4 py-3 border rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500"
                                    >
                                    @error('published_at')
                                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <label class="flex items-center gap-3">
                                    <input
                                        type="checkbox"
                                        name="publish_now"
                                        value="1"
                                        class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                                        @checked(old('publish_now'))
                                    >
                                    <span class="text-sm text-slate-700">Одоо нийтлэх</span>
                                </label>
                            </div>
                        </div>

                        <div class="p-6 bg-white border shadow-sm rounded-3xl border-slate-200">
                            <div class="flex flex-col gap-3">
                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center w-full px-4 py-3 text-sm font-medium text-white transition rounded-xl bg-emerald-600 hover:bg-emerald-700"
                                >
                                    Хадгалах
                                </button>

                                <a
                                    href="{{ route('admin.news.index') }}"
                                    class="inline-flex items-center justify-center w-full px-4 py-3 text-sm font-medium transition border rounded-xl border-slate-300 text-slate-700 hover:bg-slate-50"
                                >
                                    Цуцлах
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const departmentSelect = document.getElementById('department_id');
            const newsTypeSelect = document.getElementById('news_type_id');

            function filterNewsTypes() {
                const selectedDepartment = departmentSelect.value;

                Array.from(newsTypeSelect.options).forEach(option => {
                    if (!option.value) {
                        option.hidden = false;
                        return;
                    }

                    const optionDepartment = option.getAttribute('data-department');
                    option.hidden = selectedDepartment && optionDepartment !== selectedDepartment;
                });

                const selectedOption = newsTypeSelect.options[newsTypeSelect.selectedIndex];
                if (selectedOption && selectedOption.hidden) {
                    newsTypeSelect.value = '';
                }
            }

            departmentSelect.addEventListener('change', filterNewsTypes);
            filterNewsTypes();
        });
    </script>
</x-app-layout>