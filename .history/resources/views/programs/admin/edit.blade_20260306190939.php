<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Хөтөлбөр засах</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl px-4 mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white rounded-lg shadow-sm dark:bg-gray-800">

                <form method="POST" action="{{ route('admin.programs.update', $program) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    {{-- School + Department --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        {{-- School --}}
                        <div>
                            <label class="block mb-1 text-sm">Сургууль</label>
                            <select id="school_id"
                                    name="school_id"
                                    class="w-full px-3 py-2 text-black border rounded">
                                <option value="">-- сонгох --</option>
                                @foreach($schools as $s)
                                    <option value="{{ $s->id }}"
                                        @selected(old('school_id', $program->department?->school_id) == $s->id)>
                                        {{ $s->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('school_id')
                                <div class="mt-1 text-sm text-red-500">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Department (Dependent) --}}
                        <div>
                            <label class="block mb-1 text-sm">Тэнхим</label>
                            <select id="department_id"
                                    name="department_id"
                                    class="w-full px-3 py-2 text-black border rounded"
                                    disabled>
                                <option value="">-- уншиж байна --</option>
                            </select>
                            @error('department_id')
                                <div class="mt-1 text-sm text-red-500">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- Degree Type --}}
                    <div>
                        <label class="block mb-1 text-sm">Боловсролын зэрэг</label>
                        <select name="degree_types_id"
                                class="w-full px-3 py-2 text-black border rounded">
                            @foreach($degreeTypes as $d)
                                <option value="{{ $d->id }}"
                                    @selected(old('degree_types_id', $program->degree_types_id) == $d->id)>
                                    {{ $d->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('degree_types_id')
                            <div class="mt-1 text-sm text-red-500">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Program Name --}}
                    <div>
                        <label class="block mb-1 text-sm">Хөтөлбөрийн нэр</label>
                        <input type="text"
                               name="name"
                               value="{{ old('name', $program->name) }}"
                               class="w-full px-3 py-2 text-black border rounded">
                        @error('name')
                            <div class="mt-1 text-sm text-red-500">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block mb-1 text-sm">Тайлбар</label>
                        <textarea name="description"
                                  rows="4"
                                  class="w-full px-3 py-2 text-black border rounded">{{ old('description', $program->description) }}</textarea>
                        @error('description')
                            <div class="mt-1 text-sm text-red-500">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="flex gap-2">
                        <button class="px-4 py-2 text-white bg-indigo-600 rounded">
                            Шинэчлэх
                        </button>
                        <a href="{{ route('admin.programs.index') }}"
                           class="px-4 py-2 bg-gray-200 rounded">
                            Буцах
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

{{-- Dependent dropdown script --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const schoolSelect = document.getElementById('school_id');
    const deptSelect   = document.getElementById('department_id');

    const selectedDepartmentId = @json(old('department_id', $program->department_id));
   const urlTemplate = @json(route('api.schools.departments', ['school' => '__id__']));

    function setDeptDisabled(message) {
        deptSelect.innerHTML = `<option value="">${message}</option>`;
        deptSelect.disabled = true;
    }

    async function loadDepartments(schoolId) {
        if (!schoolId) {
            setDeptDisabled('-- сургуулиа түрүүлж сонгоно уу --');
            return;
        }

        setDeptDisabled('Loading...');
 const url = urlTemplate.replace('__id__', schoolId);
        try {
            const res = await fetch(url, {
                headers: { 'Accept': 'application/json' },
                 credentials: 'same-origin'
            });

            if (!res.ok) throw new Error('татахад алдаа гарлаа');

            const departments = await res.json();

            deptSelect.disabled = false;
            deptSelect.innerHTML =
                `<option value="">-- - --</option>` +
                departments.map(d =>
                    `<option value="${d.id}">${d.name}</option>`
                ).join('');

            if (selectedDepartmentId) {
                deptSelect.value = String(selectedDepartmentId);
            }

        } catch (e) {
            console.error(e);
            setDeptDisabled('Error loading departments');
        }
    }

    schoolSelect.addEventListener('change', () => {
        deptSelect.value = '';
        loadDepartments(schoolSelect.value);
    });

    loadDepartments(schoolSelect.value);
});
</script>
</x-app-layout>