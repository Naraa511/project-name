<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Хөтөлбөр засах</h2>
                <p class="text-sm text-slate-500">Одоогийн хөтөлбөрийн мэдээллийг шинэчилж хадгална.</p>
            </div>

            <a
                href="{{ route('admin.programs.index') }}"
                class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium transition border rounded-xl border-slate-200 text-slate-700 hover:bg-slate-50"
            >
                Буцах
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl px-4 mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                {{-- Left info panel --}}
                <div class="lg:col-span-1">
                    <div class="p-6 shadow-sm bg-gradient-to-br from-amber-500 to-orange-500 rounded-3xl">
                        <h3 class="text-xl font-semibold text-white">Хөтөлбөр засварлах</h3>
                        <p class="mt-3 text-sm leading-6 text-white/90">
                            Доорх мэдээллийг шинэчлээд хадгалснаар хөтөлбөрийн бүртгэл шинэ утгаар солигдоно.
                        </p>

                        <div class="pt-5 mt-5 space-y-3 text-sm border-t border-white/20 text-white/90">
                            @foreach ([
                                'Сургууль болон тэнхимийг шалгана',
                                'Боловсролын зэргийг зөв сонгоно',
                                'Хөтөлбөрийн нэрийг шинэчилнэ',
                                'Тайлбарыг засварлаад хадгална',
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
                    <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                        <div class="px-6 py-5 border-b bg-slate-50 border-slate-100 sm:px-8">
                            <h3 class="text-lg font-semibold text-slate-800">Хөтөлбөрийн мэдээлэл</h3>
                            <p class="mt-1 text-sm text-slate-500">Доорх талбаруудыг засварлаад шинэчилнэ үү.</p>
                        </div>

                        <form
                            method="POST"
                            action="{{ route('admin.programs.update', $program) }}"
                            class="px-6 py-6 space-y-6 sm:px-8"
                            enctype="multipart/form-data"
                        >
                            @csrf
                            @method('PUT')

                            <div class="grid gap-6 md:grid-cols-2">
                                {{-- School --}}
                                                                <x-form.field
                                                                    name="school_id"
                                                                    label="Сургууль"
                                                                    :required="true"
                                                                    :error="$errors->first('school_id')"
                                                                >
                                                                    <x-form.select name="school_id" id="school_id">
                                                                        <option value="">-- сонгох --</option>
                                                                        @foreach($schools as $school)
                                                                            <option
                                                                                value="{{ $school->id }}"
                                                                                @selected(old('school_id', $program->department?->school_id) == $school->id)
                                                                            >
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
                                                                        <option value="">-- уншиж байна... --</option>
                                                                    </x-form.select>
                                                                </x-form.field>

                                                                {{-- Degree Type --}}
                                                                <x-form.field
                                                                    name="degree_types_id"
                                                                    label="Боловсролын зэрэг"
                                                                    :required="true"
                                                                    :error="$errors->first('degree_types_id')"
                                                                    class="md:col-span-2"
                                                                >
                                                                    <x-form.select name="degree_types_id">
                                                                        <option value="">-- сонгох --</option>
                                                                        @foreach($degreeTypes as $degreeType)
                                                                            <option
                                                                                value="{{ $degreeType->id }}"
                                                                                @selected(old('degree_types_id', $program->degree_types_id) == $degreeType->id)
                                                                            >
                                                                                {{ $degreeType->name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </x-form.select>
                                                                </x-form.field>

                                                                {{-- Program Name --}}
                                                                <x-form.field
                                                                    name="name"
                                                                    label="Хөтөлбөрийн нэр"
                                                                    :required="true"
                                                                    :error="$errors->first('name')"
                                                                    class="md:col-span-2"
                                                                >
                                                                    <x-form.input
                                                                        name="name"
                                                                        type="text"
                                                                        :value="$program->name"
                                                                        placeholder="Жишээ: Компьютерын ухаан"
                                                                    />
                                                                </x-form.field>
                                                                
                                                            @if($program->image)
                                                                <div class="md:col-span-2">
                                                                    <label class="block mb-2 text-sm font-semibold text-slate-700">
                                                                        Одоогийн зураг
                                                                    </label>

                                                                    <img
                                                                        src="{{ asset('storage/' . $program->image) }}"
                                                                        alt="{{ $program->name }}"
                                                                        class="object-cover w-40 border h-28 rounded-2xl border-slate-200"
                                                                    >
                                                                </div>
                                                            @endif

                                                            <x-form.field
                                                                name="image"
                                                                label="Хөтөлбөрийн зураг"
                                                                :error="$errors->first('image')"
                                                                hint="PNG, JPG, JPEG зураг оруулна."
                                                                class="md:col-span-2"
                                                            >
                                                                <input
                                                                    type="file"
                                                                    name="image"
                                                                    id="image"
                                                                    accept="image/*"
                                                                    class="block w-full text-sm text-slate-700 file:mr-4 file:rounded-xl file:border-0 file:bg-sky-50 file:px-4 file:py-2.5 file:font-medium file:text-sky-700 hover:file:bg-sky-100"
                                                                >
                                                            </x-form.field>
                                                            <div class="mt-6 md:col-span-2">
                                                                <label class="block mb-3 text-sm font-semibold text-slate-700">
                                                                    Сургалтын хэлбэр
                                                                </label>

                                                                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                                                    @foreach($studyModes as $mode)
                                                                        <label class="flex items-center gap-3 p-3 transition border rounded-xl border-slate-200 hover:bg-slate-50">
                                                                            <input
                                                                                type="checkbox"
                                                                                name="study_modes[]"
                                                                                value="{{ $mode->id }}"
                                                                                class="w-4 h-4 rounded text-emerald-600 border-slate-300 focus:ring-emerald-500"
                                                                                {{ in_array($mode->id, old('study_modes', $program->studyModes->pluck('id')->toArray())) ? 'checked' : '' }}
                                                                            >
                                                                            <span class="text-sm text-slate-700">{{ $mode->name }}</span>
                                                                        </label>
                                                                    @endforeach
                                                                </div>

                                                                @error('study_modes')
                                                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                                                @enderror

                                                                @error('study_modes.*')
                                                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                                                @enderror
                                                            </div>
                                {{-- Description --}}
                                <x-form.field
                                    name="description"
                                    label="Тайлбар"
                                    :error="$errors->first('description')"
                                    hint="Хөтөлбөрийн тайлбарыг шинэчилж болно."
                                    class="md:col-span-2"
                                >
                                    <x-form.textarea
                                        name="description"
                                        id="description"
                                        rows="5"
                                        :value="$program->description"
                                        placeholder="Хөтөлбөрийн товч тайлбар..."
                                    />
                                </x-form.field>
                            </div>

                            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center sm:justify-end">
                                <a
                                    href="{{ route('admin.programs.index') }}"
                                    class="inline-flex items-center justify-center px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50"
                                >
                                    Болих
                                </a>

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-amber-500 hover:bg-amber-600"
                                >
                                    Шинэчлэх
                                </button>
                            </div>
                        </form>
                    </div>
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
                $('#description').summernote({
                    height: 300,
                    placeholder: 'Хөтөлбөрийн товч тайлбар бичнэ үү...',
                    toolbar: [
                        ['fontname', ['fontname']],
                        ['style', ['style']],
                        ['font', ['bold', 'underline', 'italic', 'clear']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link', 'picture', 'table']],
                        ['view', ['codeview']]
                    ]
                });
            });
        </script>
    @endpush
    {{-- Dependent dropdown script --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const schoolSelect = document.getElementById('school_id');
            const departmentSelect = document.getElementById('department_id');

            const selectedDepartmentId = @json(old('department_id', $program->department_id));
            const departmentsUrlTemplate = @json(route('api.schools.departments', ['school' => '__ID__']));

            function renderDepartmentOptions(options, placeholder = '-- тэнхим сонгох --') {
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

                if (selectedDepartmentId) {
                    departmentSelect.value = String(selectedDepartmentId);
                }
            }

            async function loadDepartments(schoolId) {
                if (!schoolId) {
                    disableDepartmentSelect('-- сургуулиа түрүүлж сонгоно уу --');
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

            schoolSelect.addEventListener('change', (event) => {
                departmentSelect.value = '';
                loadDepartments(event.target.value);
            });

            loadDepartments(schoolSelect.value);
        });
    </script>
</x-app-layout>