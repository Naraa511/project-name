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
                <p class="text-sm text-slate-500">Шинэ хөтөлбөрийн мэдээллийг оруулж хадгална.</p>
            </div>

            <a href="{{ route('admin.programs.index') }}" class="{{ $buttonSecondaryClass }}">
                Буцах
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl px-4 mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                {{-- Left info panel --}}
                <div class="lg:col-span-1">
                    <div class="p-6 shadow-sm bg-gradient-to-br from-indigo-500 to-sky-500 rounded-3xl">
                        <h3 class="text-xl font-semibold text-white">Шинэ хөтөлбөр үүсгэх</h3>
                        <p class="mt-3 text-sm leading-6 text-white/90">
                            Сургууль, тэнхим, боловсролын зэрэг болон хөтөлбөрийн нэрийг зөв оруулснаар мэдээлэл зөв хадгалагдана.
                        </p>

                        <div class="pt-5 mt-5 space-y-3 text-sm border-t border-white/20 text-white/90">
                            @foreach ([
                                'Эхлээд сургуулиа сонгоно',
                                'Дараа нь тэнхимээ сонгоно',
                                'Боловсролын зэргээ тохируулна',
                                'Хөтөлбөрийн нэр, тайлбараа бөглөөд хадгална',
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
                            <p class="mt-1 text-sm text-slate-500">Доорх талбаруудыг бөглөөд хадгална уу.</p>
                        </div>

                        <form method="POST" action="{{ route('admin.programs.store') }}" class="px-6 py-6 space-y-6 sm:px-8">
                            @csrf

                            <div class="grid gap-6 md:grid-cols-2">
                                {{-- School --}}
                                <div>
                                    <label for="school_id" class="{{ $labelClass }}">
                                        Сургууль <span class="text-red-500">*</span>
                                    </label>
                                    <select
                                        id="school_id"
                                        name="school_id"
                                        class="@error('school_id') {{ $errorFieldClass }} @else {{ $normalFieldClass }} @enderror"
                                    >
                                        <option value="">-- сонгох --</option>
                                        @foreach($schools as $school)
                                            <option value="{{ $school->id }}" @selected(old('school_id') == $school->id)>
                                                {{ $school->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('school_id')
                                        <div class="{{ $errorClass }}">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Department --}}
                                <div>
                                    <label for="department_id" class="{{ $labelClass }}">
                                        Тэнхим <span class="text-red-500">*</span>
                                    </label>
                                    <select
                                        id="department_id"
                                        name="department_id"
                                        class="@error('department_id') {{ $errorFieldClass }} @else {{ $normalFieldClass }} @enderror"
                                        disabled
                                    >
                                        <option value="">-- сургуулиа эхлээд сонгоно уу --</option>
                                    </select>
                                    @error('department_id')
                                        <div class="{{ $errorClass }}">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Degree type --}}
                                <div class="md:col-span-2">
                                    <label for="degree_types_id" class="{{ $labelClass }}">
                                        Боловсролын зэрэг <span class="text-red-500">*</span>
                                    </label>
                                    <select
                                        id="degree_types_id"
                                        name="degree_types_id"
                                        class="@error('degree_types_id') {{ $errorFieldClass }} @else {{ $normalFieldClass }} @enderror"
                                    >
                                        <option value="">-- сонгох --</option>
                                        @foreach($degreeTypes as $degreeType)
                                            <option value="{{ $degreeType->id }}" @selected(old('degree_types_id') == $degreeType->id)>
                                                {{ $degreeType->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('degree_types_id')
                                        <div class="{{ $errorClass }}">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Program name --}}
                                <div class="md:col-span-2">
                                    <label for="name" class="{{ $labelClass }}">
                                        Хөтөлбөрийн нэр <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        id="name"
                                        type="text"
                                        name="name"
                                        value="{{ old('name') }}"
                                        placeholder="Жишээ: Компьютерын ухаан"
                                        class="@error('name') {{ $errorFieldClass }} @else {{ $normalFieldClass }} @enderror"
                                    >
                                    @error('name')
                                        <div class="{{ $errorClass }}">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Description --}}
                                <div class="md:col-span-2">
                                    <label for="description" class="{{ $labelClass }}">
                                        Тайлбар
                                    </label>
                                    <textarea
                                        id="description"
                                        name="description"
                                        rows="5"
                                        placeholder="Хөтөлбөрийн товч тайлбар..."
                                        class="@error('description') {{ $errorFieldClass }} @else {{ $normalFieldClass }} @enderror"
                                    >{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="{{ $errorClass }}">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center sm:justify-end">
                                <a href="{{ route('admin.programs.index') }}" class="{{ $buttonSecondaryClass }}">
                                    Болих
                                </a>

                                <button type="submit" class="{{ $buttonPrimaryClass }}">
                                    Хадгалах
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const schoolSelect = document.getElementById('school_id');
            const departmentSelect = document.getElementById('department_id');

            const oldDepartmentId = @json(old('department_id'));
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

                if (oldDepartmentId) {
                    departmentSelect.value = String(oldDepartmentId);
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
                loadDepartments(event.target.value);
            });

            loadDepartments(schoolSelect.value);
        });
    </script>
</x-app-layout>