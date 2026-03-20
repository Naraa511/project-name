<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Department Menu нэмэх</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl px-4 mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
                <form method="POST" action="{{ route('department-menus.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block mb-1 text-sm font-medium">Menu нэр</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="w-full px-3 py-2 text-black border rounded"
                        >
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    @if(auth()->user()->role?->name === 'admin')
                        <div>
                            <label class="block mb-1 text-sm font-medium">School</label>
                            <select
                                id="school_id"
                                name="school_id"
                                class="w-full px-3 py-2 text-black border rounded"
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
                            <label class="block mb-1 text-sm font-medium">Department</label>
                            <select
                                id="department_id"
                                name="department_id"
                                class="w-full px-3 py-2 text-black border rounded"
                            >
                                <option value="">-- эхлээд сургууль сонгоно уу --</option>
                            </select>
                            @error('department_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @else
                        <input type="hidden" name="department_id" value="{{ auth()->user()->department_id }}">
                    @endif

                    <div>
                        <label class="block mb-1 text-sm font-medium">Parent menu</label>
                        <select id="parent_id" name="parent_id" class="w-full px-3 py-2 text-black border rounded">
                            <option value="">-- үндсэн menu --</option>

                            @if(auth()->user()->role?->name === 'teacher')
                                @foreach($parents as $parent)
                                    <option value="{{ $parent->id }}" @selected(old('parent_id') == $parent->id)>
                                        {{ $parent->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @error('parent_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm font-medium">URL</label>
                        <input
                            type="text"
                            name="url"
                            value="{{ old('url') }}"
                            class="w-full px-3 py-2 text-black border rounded"
                            placeholder="/departments/4/about эсвэл #"
                        >
                        @error('url')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-2">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            id="is_active"
                            @checked(old('is_active', true))
                        >
                        <label for="is_active">Идэвхтэй</label>
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="px-4 py-2 text-white bg-indigo-600 rounded hover:bg-indigo-700"
                        >
                            Хадгалах
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@if(auth()->user()->role?->name === 'admin')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const school = document.getElementById('school_id');
    const department = document.getElementById('department_id');
    const parent = document.getElementById('parent_id');

    const oldDepartmentId = @json(old('department_id'));
    const oldParentId = @json(old('parent_id'));

    const departmentUrlTemplate = @json(route('api.schools.departments', ['school' => '__ID__']));
    const parentUrlTemplate = @json(route('api.departments.parent-menus', ['department' => '__ID__']));

    const setDepartmentState = (disabled, placeholder, optionsHtml = '') => {
        department.disabled = disabled;
        department.innerHTML = `<option value="">${placeholder}</option>` + optionsHtml;
    };

    const setParentState = (disabled, placeholder, optionsHtml = '') => {
        parent.disabled = disabled;
        parent.innerHTML = `<option value="">${placeholder}</option>` + optionsHtml;
    };

    const loadDepartments = async (schoolId, selectedId = null) => {
        if (!schoolId) {
            setDepartmentState(true, '-- эхлээд сургууль сонгоно уу --');
            setParentState(true, '-- эхлээд тэнхим сонгоно уу --');
            return;
        }

        setDepartmentState(true, 'Уншиж байна...');
        setParentState(true, '-- эхлээд тэнхим сонгоно уу --');

        try {
            const url = departmentUrlTemplate.replace('__ID__', schoolId);
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            });

            if (!response.ok) throw new Error('Departments load failed');

            const items = await response.json();

            let options = '';
            items.forEach(item => {
                const selected = String(selectedId) === String(item.id) ? 'selected' : '';
                options += `<option value="${item.id}" ${selected}>${item.name}</option>`;
            });

            setDepartmentState(false, '-- тэнхим сонгох --', options);

            if (selectedId) {
                loadParents(selectedId, oldParentId);
            }
        } catch (error) {
            setDepartmentState(true, '-- department ачаалж чадсангүй --');
            setParentState(true, '-- parent menu ачаалж чадсангүй --');
        }
    };

    const loadParents = async (departmentId, selectedId = null) => {
        if (!departmentId) {
            setParentState(true, '-- эхлээд тэнхим сонгоно уу --');
            return;
        }

        setParentState(true, 'Уншиж байна...');

        try {
            const url = parentUrlTemplate.replace('__ID__', departmentId);
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            });

            if (!response.ok) throw new Error('Parents load failed');

            const items = await response.json();

            let options = '';
            items.forEach(item => {
                const selected = String(selectedId) === String(item.id) ? 'selected' : '';
                options += `<option value="${item.id}" ${selected}>${item.name}</option>`;
            });

            setParentState(false, '-- үндсэн menu --', options);
        } catch (error) {
            setParentState(true, '-- parent menu ачаалж чадсангүй --');
        }
    };

    school.addEventListener('change', () => {
        setParentState(true, '-- эхлээд тэнхим сонгоно уу --');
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