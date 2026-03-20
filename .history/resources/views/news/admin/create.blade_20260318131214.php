<x-app-layout>
    @php
        $inputClass = 'w-full px-4 py-3 text-sm text-slate-900 bg-white border border-slate-200 rounded-2xl placeholder-slate-400 transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100';
        $labelClass = 'block mb-2 text-sm font-semibold text-slate-700';
        $errorClass = 'mt-2 text-sm text-rose-600';
        $secondaryButtonClass = 'inline-flex items-center justify-center px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50';
        $primaryButtonClass = 'inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-emerald-600 hover:bg-emerald-700';
        $cardClass = 'bg-white border border-slate-200 rounded-3xl shadow-sm';
    @endphp

    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Мэдээ нэмэх</h2>
                <p class="text-sm text-slate-500">
                    Шинэ мэдээ бүртгэж, тэнхим болон мэдээний төрөлтэй холбоно.
                </p>
            </div>

            <a href="{{ route('admin.news.index') }}" class="{{ $secondaryButtonClass }}">
                Буцах
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl px-4 mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                {{-- Left info panel --}}
                <div class="lg:col-span-1">
                    <div class="p-6 shadow-sm bg-gradient-to-br from-emerald-500 to-teal-500 rounded-3xl">
                        <h3 class="text-xl font-semibold text-white">Шинэ мэдээ нийтлэх</h3>
                        <p class="mt-3 text-sm leading-6 text-white/90">
                            Мэдээний гарчиг, агуулга, зураг болон нийтлэх тохиргоог зөв бөглөснөөр
                            веб дээр илүү цэгцтэй, ойлгомжтой харагдана.
                        </p>

                        <div class="pt-5 mt-5 space-y-3 text-sm border-t border-white/20 text-white/90">
                            @foreach ([
                                'Эхлээд мэдээний гарчиг оруулна',
                                'Дараа нь агуулгаа дэлгэрэнгүй бичнэ',
                                'Тэнхим болон мэдээний төрлөө сонгоно',
                                'Нийтлэх огноо тохируулаад хадгална',
                            ] as $index => $step)
                                <div class="flex gap-3">
                                    <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">
                                        {{ $index + 1 }}
                                    </span>
                                    <span>{{ $step }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Form panel --}}
                <div class="lg:col-span-2">
                    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <div class="{{ $cardClass }}">
                            <div class="px-6 py-5 border-b bg-slate-50 border-slate-100 sm:px-8 rounded-t-3xl">
                                <h3 class="text-lg font-semibold text-slate-800">Үндсэн мэдээлэл</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Мэдээний гарчиг болон агуулгыг бөглөнө үү.
                                </p>
                            </div>

                            <div class="px-6 py-6 space-y-6 sm:px-8">
                                <div>
                                    <label for="name" class="{{ $labelClass }}">Гарчиг <span class="text-rose-500">*</span></label>
                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        value="{{ old('name') }}"
                                        class="{{ $inputClass }}"
                                        placeholder="Жишээ: Тэнхимийн шинэ мэдээ"
                                    >
                                    @error('name')
                                        <p class="{{ $errorClass }}">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="content" class="{{ $labelClass }}">Агуулга <span class="text-rose-500">*</span></label>
                                    <textarea
                                        id="content"
                                        name="content"
                                        rows="10"
                                        class="{{ $inputClass }}"
                                        placeholder="Мэдээний дэлгэрэнгүй агуулга..."
                                    >{{ old('content') }}</textarea>
                                    @error('content')
                                        <p class="{{ $errorClass }}">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="{{ $cardClass }}">
                            <div class="px-6 py-5 border-b bg-slate-50 border-slate-100 sm:px-8 rounded-t-3xl">
                                <h3 class="text-lg font-semibold text-slate-800">Зураг</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Мэдээний нүүр зураг оруулна уу.
                                </p>
                            </div>

                            <div class="px-6 py-6 sm:px-8">
                                <div>
                                    <label for="image" class="{{ $labelClass }}">Нүүр зураг</label>
                                    <input
                                        type="file"
                                        id="image"
                                        name="image"
                                        accept=".jpg,.jpeg,.png,.webp"
                                        class="block w-full text-sm text-slate-700 file:mr-4 file:rounded-2xl file:border-0 file:bg-emerald-50 file:px-4 file:py-2.5 file:font-medium file:text-emerald-700 hover:file:bg-emerald-100"
                                    >
                                    <p class="mt-2 text-xs text-slate-500">
                                        JPG, JPEG, PNG, WEBP файл оруулж болно.
                                    </p>
                                    @error('image')
                                        <p class="{{ $errorClass }}">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="{{ $cardClass }}">
                            <div class="px-6 py-5 border-b bg-slate-50 border-slate-100 sm:px-8 rounded-t-3xl">
                                <h3 class="text-lg font-semibold text-slate-800">Тохиргоо</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Мэдээний төрөл болон нийтлэх тохиргоо.
                                </p>
                            </div>

                            <div class="grid gap-6 px-6 py-6 sm:px-8 md:grid-cols-2">
                                <div>
                                    <label for="department_id" class="{{ $labelClass }}">Тэнхим <span class="text-rose-500">*</span></label>
                                    <select
                                        id="department_id"
                                        name="department_id"
                                        class="{{ $inputClass }}"
                                    >
                                        <option value="">-- Сонгох --</option>
                                        @foreach($departments as $department)
                                            <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>
                                                {{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('department_id')
                                        <p class="{{ $errorClass }}">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="news_type_id" class="{{ $labelClass }}">Мэдээний төрөл <span class="text-rose-500">*</span></label>
                                    <select
                                        id="news_type_id"
                                        name="news_type_id"
                                        class="{{ $inputClass }}"
                                    >
                                        <option value="">-- Сонгох --</option>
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
                                        <p class="{{ $errorClass }}">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="md:col-span-2">
                                    <label for="published_at" class="{{ $labelClass }}">Нийтлэх огноо</label>
                                    <input
                                        type="datetime-local"
                                        id="published_at"
                                        name="published_at"
                                        value="{{ old('published_at') }}"
                                        class="{{ $inputClass }}"
                                    >
                                    @error('published_at')
                                        <p class="{{ $errorClass }}">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="md:col-span-2">
                                    <label class="flex items-start gap-3 p-4 border rounded-2xl border-slate-200 bg-slate-50/70">
                                        <input
                                            type="checkbox"
                                            name="publish_now"
                                            value="1"
                                            class="mt-1 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                                            @checked(old('publish_now'))
                                        >
                                        <span>
                                            <span class="block text-sm font-semibold text-slate-700">Одоо нийтлэх</span>
                                            <span class="block mt-1 text-xs text-slate-500">
                                                Чагталбал мэдээ шууд нийтлэгдэнэ. Чагтлахгүй бол нийтлэх огноогоор эсвэл дараа нь нийтэлж болно.
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                            <a href="{{ route('admin.news.index') }}" class="{{ $secondaryButtonClass }}">
                                Цуцлах
                            </a>

                            <button type="submit" class="{{ $primaryButtonClass }}">
                                Хадгалах
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    @endpush

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

        <script>
            $(function () {
                $('#content').summernote({
                    height: 350,
                    placeholder: 'Мэдээний дэлгэрэнгүй агуулга бичнэ үү...',
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'underline', 'italic', 'clear']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link', 'picture', 'table']],
                        ['view', ['codeview']]
                    ]
                });
            });
        </script>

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

                        const optionDepartment = option.dataset.department;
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
    @endpush
</x-app-layout>