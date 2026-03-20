<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Edit User</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white rounded-lg shadow-sm dark:bg-gray-800">
                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    {{-- Username --}}
                    <div>
                        <label class="block mb-1 text-sm">Username</label>
                        <input name="username"
                               value="{{ old('username', $user->username) }}"
                               class="w-full px-3 py-2 text-black border rounded">
                        @error('username') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block mb-1 text-sm">Email</label>
                        <input name="email"
                               value="{{ old('email', $user->email) }}"
                               class="w-full px-3 py-2 text-black border rounded">
                        @error('email') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    {{-- Password (optional) --}}
                    <div>
                        <label class="block mb-1 text-sm">
                            New Password (leave blank to keep current)
                        </label>
                        <input type="password" name="password"
                               class="w-full px-3 py-2 text-black border rounded">
                        @error('password') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    {{-- Role --}}
                    <div>
                        <label class="block mb-1 text-sm">Role</label>
                        <select name="role_id"
                                id="role_id"
                                class="w-full px-3 py-2 text-black border rounded">
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}"
                                    @selected(old('role_id', $user->role_id) == $role->id)>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('role_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block mb-1 text-sm">Status</label>
                        <select name="status"
                                class="w-full px-3 py-2 text-black border rounded">
                            @foreach(['active','inactive','suspended'] as $s)
                                <option value="{{ $s }}"
                                    @selected(old('status', $user->status) == $s)>
                                    {{ $s }}
                                </option>
                            @endforeach
                        </select>
                        @error('status') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    {{-- School / Department --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block mb-1 text-sm">School</label>
                            <select id="school_id"
                                    name="school_id"
                                    class="w-full px-3 py-2 text-black border rounded">
                                <option value="">-- none --</option>
                                @foreach($schools as $school)
                                    <option value="{{ $school->id }}"
                                        @selected(old('school_id', $user->school_id) == $school->id)>
                                        {{ $school->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('school_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block mb-1 text-sm">Department</label>
                            <select id="department_id"
                                    name="department_id"
                                    class="w-full px-3 py-2 text-black border rounded"
                                    disabled>
                                <option value="">-- select school first --</option>
                            </select>
                            @error('department_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex gap-2">
                        <button class="px-4 py-2 text-white bg-indigo-600 rounded">
                            Update
                        </button>
                        <a class="px-4 py-2 bg-gray-200 rounded"
                           href="{{ route('admin.users.index') }}">
                            Back
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

{{-- Dependent dropdown script --}}
<script>
document.addEventListener('DOMContentLoaded', () => {

    const roleSelect = document.getElementById('role_id');
    const schoolSelect = document.getElementById('school_id');
    const deptSelect = document.getElementById('department_id');

    const urlTpl = @json(route('api.schools.departments', ['school' => '__ID__']));
    const roles = @json($roles->map(fn($r) => ['id' => $r->id, 'name' => $r->name]));

    const adminRoleId = (roles.find(r => r.name === 'admin') || {}).id;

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

            const res = await fetch(url, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
                signal: controller.signal,
            });
            if (!res.ok) throw new Error(`HTTP ${res.status}`);

             const items = await res.json(); 

             const selectedId = dept.dataset.selectedId || '';

             const options = items.map(d => {
                    const selected = selectedId && String(selectedId) === String(d.id) ? ' selected' : '';
                    return `<option value="${d.id}"${selected}>${escapeHtml(d.name)}</option>`;
                }).join('');

                setDeptState(false, '-- select --', options);
                 dept.dataset.selectedId = '';

        } catch (err) {
                if (err.name === 'AbortError') return;
                console.error('Departments load failed:', err);
                setDeptState(true, '-- error loading departments --');
        }
    };
    dept.dataset.selectedId = @json(old('department_id'));


    roleSelect.addEventListener('change', () => {
        const adminNow = toggleSchoolDept();
        if (!adminNow) loadDepartments(school.value);
    });
    schoolSelect.addEventListener('change', () => {
        dept.dataset.selectedId = ''; // school солигдоход хуучин dept хэрэггүй
        loadDepartments(school.value);
    });

    schoolSelect.addEventListener('change', () => {
        loadDepartments(schoolSelect.value);
    });

    // initial load
        const adminNow = toggleSchoolDept();
        if (!adminNow) loadDepartments(school.value);
});
</script>

</x-app-layout>