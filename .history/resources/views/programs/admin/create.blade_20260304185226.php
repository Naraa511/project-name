<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Add Program (Admin)</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl px-4 mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white rounded-lg shadow-sm dark:bg-gray-800">
                <form method="POST" action="{{ route('admin.programs.store') }}" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block mb-1 text-sm">School</label>
                            <select id="school_id" name="school_id" class="w-full px-3 py-2 text-black border rounded">
                                <option value="">-- select --</option>
                                @foreach($schools as $s)
                                    <option value="{{ $s->id }}" @selected(old('school_id') == $s->id)>{{ $s->name }}</option>
                                @endforeach
                            </select>
                            @error('school_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block mb-1 text-sm">Department</label>
                            <select id="department_id" name="department_id" class="w-full px-3 py-2 text-black border rounded" disabled>
                                <option value="">-- select school first --</option>
                            </select>
                            @error('department_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Degree type</label>
                        <select name="degree_types_id" class="w-full px-3 py-2 text-black border rounded">
                            @foreach($degreeTypes as $d)
                                <option value="{{ $d->id }}" @selected(old('degree_types_id') == $d->id)>{{ $d->name }}</option>
                            @endforeach
                        </select>
                        @error('degree_types_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Program name</label>
                        <input name="name" value="{{ old('name') }}" class="w-full px-3 py-2 text-black border rounded">
                        @error('name') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Description</label>
                        <textarea name="description" class="w-full px-3 py-2 text-black border rounded" rows="4">{{ old('description') }}</textarea>
                        @error('description') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div class="flex gap-2">
                        <button class="px-4 py-2 text-white bg-indigo-600 rounded">Save</button>
                        <a class="px-4 py-2 bg-gray-200 rounded" href="{{ route('admin.programs.index') }}">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const schoolSelect = document.getElementById('school_id');
    const deptSelect = document.getElementById('department_id');
    const oldDepartmentId = @json(old('department_id'));

    // ✅ энд route template үүсгэнэ
    //const urlTpl = @json(url('/schools/__ID__/departments'));
    // хэрвээ api.php дээр хийсэн бол:
   //const urlTpl = @json(url('/api/schools/__ID__/departments'));
 const urlTpl = @json(route('api.schools.departments', ['school' => '__ID__']));
    function setDeptDisabled(message) {
        deptSelect.innerHTML = `<option value="">${message}</option>`;
        deptSelect.disabled = true;
    }

    async function loadDepartments(schoolId) {
        if (!schoolId) {
            setDeptDisabled('-- select school first --');
            return;
        }

        setDeptDisabled('Loading...');

        try {
            const url = urlTpl.replace('__ID__', schoolId);
            const res = await fetch(url, { headers: { 'Accept': 'application/json' },         
                    credentials: 'same-origin',
                    signal: controller.signal, });
            if (!res.ok) throw new Error('Failed');

            const departments = await res.json();

            deptSelect.disabled = false;
            deptSelect.innerHTML =
                `<option value="">-- select --</option>` +
                departments.map(d => `<option value="${d.id}">${d.name}</option>`).join('');

            // old value (validation fail болоод буцаад ирэхэд)
            if (oldDepartmentId) deptSelect.value = String(oldDepartmentId);
        } catch (e) {
            console.error(e);
            setDeptDisabled('Error loading departments');
        }
    }

    schoolSelect.addEventListener('change', () => loadDepartments(schoolSelect.value));
    loadDepartments(schoolSelect.value);
});
</script>
</x-app-layout>