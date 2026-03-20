<x-app-layout>
    @php
        $secondaryButtonClass = 'inline-flex items-center justify-center px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50';
        $primaryButtonClass = 'inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600';
        $cardClass = 'bg-white border border-slate-200 rounded-3xl shadow-sm';

        $selectedSchoolId = old('school_id', optional($news->department)->school_id);
        $selectedDepartmentId = old('department_id', $news->department_id);
        $selectedNewsTypeId = old('news_type_id', $news->news_type_id);
        $publishedAtValue = old(
            'published_at',
            optional($news->published_at)?->format('Y-m-d\TH:i')
        );
    @endphp

    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Мэдээ засах</h2>
                <p class="text-sm text-slate-500">
                    Мэдээний мэдээллийг шинэчилж, сургууль, тэнхим болон мэдээний төрөлтэй холбоно.
                </p>
            </div>

            <a href="{{ route('admin.news.index') }}" class="{{ $secondaryButtonClass }}">
                Буцах
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl px-4 mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid gap-6 lg:grid-cols-3">
                    {{-- Left sidebar --}}
                    <div class="space-y-6 lg:col-span-1">
                        <div class="{{ $cardClass }}">
                            <div class="px-6 py-5 border-b bg-slate-50 border-slate-100 rounded-t-3xl">
                                <h3 class="text-lg font-semibold text-slate-800">Зураг</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Мэдээний нүүр зургийг шинэчилж болно.
                                </p>
                            </div>

                            <div class="px-6 py-6 space-y-5">
                                @if($news->image)
                                    <div>
                                        <p class="mb-2 text-sm font-medium text-slate-700">Одоогийн зураг</p>
                                        <div class="overflow-hidden border rounded-2xl border-slate-200 bg-slate-50">
                                            <img
                                                src="{{ asset('storage/' . $news->image) }}"
                                                alt="{{ $news->name }}"
                                                class="object-cover w-full h-52"
                                            >
                                        </div>
                                    </div>
                                @endif

                                <x-form.field
                                    name="image"
                                    label="Нүүр зураг солих"
                                    :error="$errors->first('image')"
                                    hint="JPG, JPEG, PNG, WEBP файл оруулж болно."
                                >
                                    <input
                                        type="file"
                                        id="image"
                                        name="image"
                                        accept=".jpg,.jpeg,.png,.webp"
                                        class="block w-full text-sm text-slate-700 file:mr-4 file:rounded-2xl file:border-0 file:bg-sky-50 file:px-4 file:py-2.5 file:font-medium file:text-sky-700 hover:file:bg-sky-100"
                                    >
                                </x-form.field>
                            </div>
                        </div>

                        <div class="{{ $cardClass }}">
                            <div class="px-6 py-5 border-b bg-slate-50 border-slate-100 rounded-t-3xl">
                                <h3 class="text-lg font-semibold text-slate-800">Тохиргоо</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Сургууль, тэнхим, мэдээний төрөл болон нийтлэх тохиргоо.
                                </p>
                            </div>

                            <div class="px-6 py-6 space-y-6">
                                <x-form.field
                                    name="school_id"
                                    label="Сургууль"
                                    :required="true"
                                    :error="$errors->first('school_id')"
                                >
                                    <x-form.select name="school_id" id="school_id">
                                        <option value="">-- Сонгох --</option>
                                        @foreach($schools as $school)
                                            <option value="{{ $school->id }}" @selected($selectedSchoolId == $school->id)>
                                                {{ $school->name }}
                                            </option>
                                        @endforeach
                                    </x-form.select>
                                </x-form.field>

                                <x-form.field
                                    name="department_id"
                                    label="Тэнхим"
                                    :required="true"
                                    :error="$errors->first('department_id')"
                                >
                                    <x-form.select name="department_id" id="department_id" disabled>
                                        <option value="">-- Эхлээд сургууль сонгоно уу --</option>
                                    </x-form.select>
                                </x-form.field>

                                <x-form.field
                                    name="news_type_id"
                                    label="Мэдээний төрөл"
                                    :required="true"
                                    :error="$errors->first('news_type_id')"
                                >
                                    <x-form.select name="news_type_id" id="news_type_id">
                                        <option value="">-- Сонгох --</option>
                                        @foreach($newsTypes as $type)
                                            <option
                                                value="{{ $type->id }}"
                                                data-department="{{ $type->department_id }}"
                                                @selected($selectedNewsTypeId == $type->id)
                                            >
                                                {{ $type->name }} @if($type->department) ({{ $type->department->name }}) @endif
                                            </option>
                                        @endforeach
                                    </x-form.select>
                                </x-form.field>

                                <x-form.field
                                    name="published_at"
                                    label="Нийтлэх огноо"
                                    :error="$errors->first('published_at')"
                                >
                                    <x-form.input
                                        type="datetime-local"
                                        name="published_at"
                                        id="published_at"
                                        :value="$publishedAtValue"
                                    />
                                </x-form.field>

                                <div class="p-4 border rounded-2xl border-slate-200 bg-slate-50/70">
                                    <label class="flex items-start gap-3">
                                        <input
                                            type="checkbox"
                                            name="publish_now"
                                            value="1"
                                            class="mt-1 rounded border-slate-300 text-sky-600 focus:ring-sky-500"
                                            @checked(old('publish_now', filled($news->published_at)))
                                        >
                                        <span>
                                            <span class="block text-sm font-semibold text-slate-700">Одоо нийтлэх</span>
                                            <span class="block mt-1 text-xs leading-5 text-slate-500">
                                                Чагталбал мэдээ нийтлэгдсэн төлөвт байна. Чагтлахгүй бол нийтлэх огноог дараа нь тохируулж болно.
                                            </span>
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Main content --}}
                    <div class="space-y-6 lg:col-span-2">
                        <div class="{{ $cardClass }}">
                            <div class="px-6 py-5 border-b bg-slate-50 border-slate-100 sm:px-8 rounded-t-3xl">
                                <h3 class="text-lg font-semibold text-slate-800">Үндсэн мэдээлэл</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Мэдээний гарчиг болон агуулгыг шинэчилнэ үү.
                                </p>
                            </div>

                            <div class="px-6 py-6 space-y-6 sm:px-8">
                                <x-form.field
                                    name="name"
                                    label="Гарчиг"
                                    :required="true"
                                    :error="$errors->first('name')"
                                >
                                    <x-form.input
                                        name="name"
                                        id="name"
                                        type="text"
                                        placeholder="Жишээ: Тэнхимийн шинэ мэдээ"
                                        :value="old('name', $news->name)"
                                    />
                                </x-form.field>

                                <x-form.field
                                    name="content"
                                    label="Агуулга"
                                    :required="true"
                                    :error="$errors->first('content')"
                                >
                                    <x-form.textarea
                                        name="content"
                                        id="content"
                                        rows="12"
                                        :value="$news->content"
                                        placeholder="Мэдээний дэлгэрэнгүй агуулга..."
                                    />
                                </x-form.field>
                            </div>
                        </div>

                        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                            <a href="{{ route('admin.news.index') }}" class="{{ $secondaryButtonClass }}">
                                Цуцлах
                            </a>

                            <button type="submit" class="{{ $primaryButtonClass }}">
                                Шинэчлэх
                            </button>
                        </div>
                    </div>
                </div>
            </form>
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
            document.addEventListener('DOMContentLoaded', () => {
                const schoolSelect = document.getElementById('school_id');
                const departmentSelect = document.getElementById('department_id');
                const newsTypeSelect = document.getElementById('news_type_id');

                const oldDepartmentId = @json($selectedDepartmentId);
                const departmentsUrlTemplate = @json(route('api.schools.departments', ['school' => '__ID__']));

                if (!schoolSelect || !departmentSelect || !newsTypeSelect) return;

                function renderDepartmentOptions(options, placeholder = '-- Тэнхим сонгох --') {
                    departmentSelect.innerHTML =
                        `<option value="">${placeholder}</option>` +
                        options.map(({ id, name }) => `<option value="${id}">${name}</option>`).join('');
                }

                function disableDepartmentSelect(message) {
                    renderDepartmentOptions([], message);
                    departmentSelect.disabled = true;
                }

                function enableDepartmentSelect(departments) {
                    renderDepartmentOptions(departments);
                    departmentSelect.disabled = false;

                    if (oldDepartmentId) {
                        departmentSelect.value = String(oldDepartmentId);
                    }

                    filterNewsTypes();
                }

                async function loadDepartments(schoolId) {
                    if (!schoolId) {
                        disableDepartmentSelect('-- Эхлээд сургууль сонгоно уу --');
                        filterNewsTypes();
                        return;
                    }

                    disableDepartmentSelect('Тэнхимүүдийг ачаалж байна...');

                    try {
                        const url = departmentsUrlTemplate.replace('__ID__', schoolId);

                        const response = await fetch(url, {
                            headers: { Accept: 'application/json' },
                            credentials: 'same-origin',
                        });

                        if (!response.ok) {
                            throw new Error('Departments fetch failed');
                        }

                        const departments = await response.json();
                        enableDepartmentSelect(departments);
                    } catch (error) {
                        console.error(error);
                        disableDepartmentSelect('Тэнхим ачаалж чадсангүй');
                    }
                }

                function filterNewsTypes() {
                    const selectedDepartment = departmentSelect.value;

                    Array.from(newsTypeSelect.options).forEach(option => {
                        if (!option.value) {
                            option.hidden = false;
                            return;
                        }

                        const optionDepartment = option.dataset.department;
                        option.hidden = !!selectedDepartment && optionDepartment !== selectedDepartment;
                    });

                    const selectedOption = newsTypeSelect.options[newsTypeSelect.selectedIndex];
                    if (selectedOption && selectedOption.hidden) {
                        newsTypeSelect.value = '';
                    }
                }

                schoolSelect.addEventListener('change', (event) => {
                    departmentSelect.value = '';
                    loadDepartments(event.target.value);
                });

                departmentSelect.addEventListener('change', filterNewsTypes);

                loadDepartments(schoolSelect.value);
            });
        </script>
    @endpush
</x-app-layout>