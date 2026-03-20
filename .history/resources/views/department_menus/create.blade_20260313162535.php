<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Цэс нэмэх</h2>
                <p class="text-sm text-slate-500">Тэнхимийн веб хуудсанд харагдах цэсний мэдээллийг оруулна.</p>
            </div>

            <a href="{{ route('department-menus.index') }}"
               class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium transition border rounded-xl border-slate-200 text-slate-700 hover:bg-slate-50">
                Буцах
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl px-4 mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                {{-- Left info panel --}}
                <div class="lg:col-span-1">
                    <div class="p-6 shadow-sm bg-gradient-to-br from-sky-500 to-cyan-500 rounded-3xl">
                        <h3 class="text-xl font-semibold text-white">Шинэ цэс үүсгэх</h3>
                        <p class="mt-3 text-sm leading-6 text-white/90">
                            Сургууль, тэнхим, эцэг цэсээ зөв сонговол цэс тань зөв бүтэцтэйгээр нэмэгдэнэ.
                        </p>

                        <div class="pt-5 mt-5 space-y-3 text-sm border-t border-white/20 text-white/90">
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">1</span>
                                <span>Эхлээд цэсний нэрээ оруулна</span>
                            </div>
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">2</span>
                                <span>Сургууль, тэнхимээ сонгоно</span>
                            </div>
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">3</span>
                                <span>Хэрэв дэд цэс бол эцэг цэсээ сонгоно</span>
                            </div>
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">4</span>
                                <span>Хадгалахад дараалал автоматаар үүснэ</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Form panel --}}
                <div class="lg:col-span-2">
                    <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                        <div class="px-6 py-5 border-b bg-slate-50 border-slate-100 sm:px-8">
                            <h3 class="text-lg font-semibold text-slate-800">Цэсний мэдээлэл</h3>
                            <p class="mt-1 text-sm text-slate-500">Доорх талбаруудыг бөглөөд хадгална уу.</p>
                        </div>

                        <form method="POST" action="{{ route('department-menus.store') }}" class="px-6 py-6 space-y-6 sm:px-8">
                            @csrf

                            <div class="grid gap-6 md:grid-cols-2">
                                <div class="md:col-span-2">
                                    <label class="block mb-2 text-sm font-semibold text-slate-700">Цэсний нэр</label>
                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ old('name') }}"
                                        placeholder="Жишээ: Танилцуулга"
                                        class="w-full px-4 py-3 text-sm transition bg-white border text-slate-900 placeholder-slate-400 rounded-2xl border-slate-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                    >
                                    @error('name')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                @if(auth()->user()->role?->name === 'admin')
                                    <div>
                                        <label class="block mb-2 text-sm font-semibold text-slate-700">Сургууль</label>
                                        <select
                                            id="school_id"
                                            name="school_id"
                                            class="w-full px-4 py-3 text-sm transition bg-white border rounded-2xl border-slate-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                        >
                                            <option value="">-- сургууль сонгох --</option>
                                            @foreach($schools as $school)
                                                <option value="{{ $school->id }}" @selected(old('school_id') == $school->id)>
                                                    {{ $school->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block mb-2 text-sm font-semibold text-slate-700">Тэнхим</label>
                                        <select
                                            id="department_id"
                                            name="department_id"
                                            class="w-full px-4 py-3 text-sm transition bg-white border rounded-2xl border-slate-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                        >
                                            <option value="">-- эхлээд сургууль сонгоно уу --</option>
                                        </select>
                                        @error('department_id')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @else
                                    <input type="hidden" name="department_id" value="{{ auth()->user()->department_id }}">
                                @endif

                    <div class="md:col-span-2">
                        <label class="block mb-2 text-sm font-semibold text-slate-700">Эцэг цэс</label>
                        <select
                            id="parent_id"
                            name="parent_id"
                            class="w-full px-4 py-3 text-sm transition bg-white border rounded-2xl border-slate-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                        >
                            <option value="">-- үндсэн цэс --</option>
                                @if(auth()->user()->role?->name === 'teacher')
                                    @foreach($parents as $parent)
                                        <option value="{{ $parent['id'] }}" @selected(old('parent_id') == $parent['id'])>
                                            {{ str_repeat('— ', $parent['level']) . $parent['name'] }}
                                        </option>
                                    @endforeach
                                @endif
                        </select>
                        <p class="mt-2 text-xs text-slate-500">
                            Хоосон орхивол үндсэн цэс болж үүснэ.
                        </p>
                        @error('parent_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                                    <label class="block mb-2 text-sm font-semibold text-slate-700">Холбоос</label>
                                    <input
                                        type="text"
                                        name="url"
                                        value="{{ old('url') }}"
                                        placeholder=""
                                        class="w-full px-4 py-3 text-sm transition bg-white border text-slate-900 placeholder-slate-400 rounded-2xl border-slate-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                    >
                                    <p class="mt-2 text-xs text-slate-500">
                                        Хэрэв холбоос өгөхгүй бол дараа нь засварлаж болно.
                                    </p>
                                    @error('url')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                    </div>
                    <div class="md:col-span-2">
                            <label class="block mb-2 text-sm font-semibold text-slate-700">Цэсний товч мэдээлэл</label>
                            <textarea
                                name="content"
                                id="content"
                                rows="8"
                                class="w-full px-4 py-3 text-sm transition bg-white border rounded-2xl border-slate-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                            >{{ old('content', $departmentMenu->content ?? '') }}</textarea>

                            @error('content')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                    </div>
                </div>


                            <div class="flex items-center justify-between gap-4 px-4 py-4 border rounded-2xl border-slate-200 bg-slate-50">
                                <div>
                                    <label for="is_active" class="text-sm font-semibold text-slate-700">Идэвхтэй төлөв</label>
                                    <p class="mt-1 text-xs text-slate-500">Идэвхтэй бол public хуудсанд харагдана.</p>
                                </div>

                                <label for="is_active" class="relative inline-flex items-center cursor-pointer">
                                    <input
                                        type="checkbox"
                                        name="is_active"
                                        value="1"
                                        id="is_active"
                                        class="sr-only peer"
                                        @checked(old('is_active', true))
                                    >
                                    <div class="w-12 h-7 transition rounded-full bg-slate-300 peer-checked:bg-sky-500 after:content-[''] after:absolute after:top-1 after:left-1 after:w-5 after:h-5 after:bg-white after:rounded-full after:transition-all peer-checked:after:translate-x-5"></div>
                                </label>
                            </div>

                            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center sm:justify-end">
                                <a href="{{ route('department-menus.index') }}"
                                   class="inline-flex items-center justify-center px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50">
                                    Болих
                                </a>

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600"
                                >
                                    Хадгалах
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
            $('#content').summernote({
                    height: 300,
                    placeholder: 'Энд цэсний дэлгэрэнгүй мэдээлэл бичнэ үү...',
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
    @endpush
  @if(auth()->user()->role?->name === 'admin')
<script>

 
document.addEventListener('DOMContentLoaded', () => {
    const school = document.getElementById('school_id');
    const department = document.getElementById('department_id');
    const parent = document.getElementById('parent_id');

    const oldDepartmentId = @json(old('department_id'));
    const oldParentId = @json(old('parent_id'));

    const departmentsUrlTemplate = @json(route('api.schools.departments', ['school' => '__ID__']));
    const parentsUrlTemplate = @json(route('api.departments.parent-menus', ['department' => '__ID__']));

    const setDepartmentState = (disabled, placeholder, optionsHtml = '') => {
        department.disabled = disabled;
        department.innerHTML = `<option value="">${placeholder}</option>` + optionsHtml;
    };

    const setParentState = (disabled, placeholder, optionsHtml = '') => {
        parent.disabled = disabled;
        parent.innerHTML = `<option value="">${placeholder}</option>` + optionsHtml;
    };

    const loadDepartments = async (schoolId, selectedDepartmentId = null) => {
        if (!schoolId) {
            setDepartmentState(true, '-- эхлээд сургууль сонгоно уу --');
            setParentState(true, '-- эхлээд тэнхим сонгоно уу --');
            return;
        }

        setDepartmentState(true, 'Уншиж байна...');
        setParentState(true, '-- эхлээд тэнхим сонгоно уу --');

        try {
            const url = departmentsUrlTemplate.replace('__ID__', schoolId);
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            });

            if (!response.ok) {
                throw new Error('Failed to load departments');
            }

            const items = await response.json();

            let options = '';
            items.forEach(item => {
                const selected = String(selectedDepartmentId) === String(item.id) ? 'selected' : '';
                options += `<option value="${item.id}" ${selected}>${item.name}</option>`;
            });

            setDepartmentState(false, '-- тэнхим сонгох --', options);

            if (selectedDepartmentId) {
                loadParents(selectedDepartmentId, oldParentId);
            }
        } catch (error) {
            setDepartmentState(true, '-- тэнхим ачаалж чадсангүй --');
            setParentState(true, '-- эцэг цэс ачаалж чадсангүй --');
        }
    };

    const loadParents = async (departmentId, selectedParentId = null) => {
        if (!departmentId) {
            setParentState(true, '-- эхлээд тэнхим сонгоно уу --');
            return;
        }

        setParentState(true, 'Уншиж байна...');

        try {
            const url = parentsUrlTemplate.replace('__ID__', departmentId);
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            });

            if (!response.ok) {
                throw new Error('Failed to load parent menus');
            }

            const items = await response.json();

            let options = '';
            items.forEach(item => {
                const selected = String(selectedParentId) === String(item.id) ? 'selected' : '';
                const prefix = '— '.repeat(item.level ?? 0);
                options += `<option value="${item.id}" ${selected}>${prefix}${item.name}</option>`;
            });

            setParentState(false, '-- үндсэн цэс --', options);
        } catch (error) {
            setParentState(true, '-- эцэг цэс ачаалж чадсангүй --');
        }
    };

    school.addEventListener('change', () => {
        loadDepartments(school.value);
    });

    department.addEventListener('change', () => {
        loadParents(department.value);
    });

    setDepartmentState(true, '-- эхлээд сургууль сонгоно уу --');
    setParentState(true, '-- эхлээд тэнхим сонгоно уу --');

    if (school.value) {
        loadDepartments(school.value, oldDepartmentId);
    }
});
</script>
@endif
</x-app-layout>