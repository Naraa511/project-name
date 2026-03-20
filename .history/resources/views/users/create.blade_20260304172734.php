<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Add User</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white rounded-lg shadow-sm dark:bg-gray-800">
                <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block mb-1 text-sm">Username</label>
                        <input name="name" value="{{ old('name') }}" class="w-full px-3 py-2 text-black border rounded">
                        @error('name') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Email</label>
                        <input name="email" value="{{ old('email') }}" class="w-full px-3 py-2 text-black border rounded">
                        @error('email') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Password</label>
                        <input type="password" name="password" class="w-full px-3 py-2 text-black border rounded">
                        @error('password') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Role</label>
                        <select name="role_id" class="w-full px-3 py-2 text-black border rounded">
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->name }}</option>
                            @endforeach
                        </select>
                        @error('role_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Status</label>
                        <select name="status" class="w-full px-3 py-2 text-black border rounded">
                            @foreach(['active','inactive','suspended'] as $s)
                                <option value="{{ $s }}" @selected(old('status','active') == $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                        @error('status') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block mb-1 text-sm">School</label>
                            <select id="school_id" name="school_id" class="w-full px-3 py-2 text-black border rounded">
                                <option value="">-- none --</option>
                                @foreach($schools as $school)
                                    <option value="{{ $school->id }}" @selected(old('school_id') == $school->id)>
                                        {{ $school->name }}
                                    </option>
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

                    <div class="flex gap-2">
                        <button class="px-4 py-2 text-white bg-indigo-600 rounded">Save</button>
                        <a class="px-4 py-2 bg-gray-200 rounded" href="{{ route('admin.users.index') }}">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
<script>
   const departmentsUrlTemplate = @json(route('api.schools.departments', ['school' => '__ID__']));
document.addEventListener('DOMContentLoaded', () => {
    const roleSelect = document.querySelector('select[name="role_id"]');
    const schoolSelect = document.getElementById('school_id');
    const deptSelect = document.getElementById('department_id');

    const oldDepartmentId = @json(old('department_id'));
    const oldSchoolId = @json(old('school_id'));
    const roles = @json($roles->map(fn($r) => ['id' => $r->id, 'name' => $r->name]));

    const adminRoleId = (roles.find(r => r.name === 'admin') || {}).id;

    function setDeptDisabled(message) {
        deptSelect.innerHTML = `<option value="">${message}</option>`;
        deptSelect.disabled = true;
    }

    function setSchoolDeptEnabled(enabled) {
        schoolSelect.disabled = !enabled;
        if (!enabled) {
            schoolSelect.value = '';
            setDeptDisabled('-- not required --');
        } else {
            if (oldSchoolId) schoolSelect.value = String(oldSchoolId);
            loadDepartments(schoolSelect.value);
        }
    }

async function loadDepartments(schoolId) {
  if (!schoolId) {
    setDeptDisabled('-- select school first --');
    return;
  }

  setDeptDisabled('Loading...');

  try {
    const url = departmentsUrlTemplate.replace('__ID__', schoolId);

    const res = await fetch(url, {
      headers: { 'Accept': 'application/json' }
    });

    if (!res.ok) throw new Error('Failed to load');

    const departments = await res.json();

    deptSelect.disabled = false;
    deptSelect.innerHTML =
      `<option value="">-- none --</option>` +
      departments.map(d => `<option value="${d.id}">${d.name}</option>`).join('');

    if (oldDepartmentId) {
      deptSelect.value = String(oldDepartmentId);
    }
  } catch (e) {
    console.error(e);
    setDeptDisabled('Error loading departments');
  }
  const res = await fetch(url, {
  headers: { 'Accept': 'application/json' },
  credentials: 'same-origin'
});
}

    // School өөрчлөгдөхөд department дахин ачаалах
    schoolSelect.addEventListener('change', () => loadDepartments(schoolSelect.value));

    // Role өөрчлөгдөхөд school/department enable/disable
    roleSelect.addEventListener('change', () => {
        const isAdmin = adminRoleId && String(roleSelect.value) === String(adminRoleId);
        setSchoolDeptEnabled(!isAdmin);
    });

    // Initial load
    const isAdminInit = adminRoleId && String(roleSelect.value) === String(adminRoleId);
    setSchoolDeptEnabled(!isAdminInit);
});

</script>
</x-app-layout>