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
  document.addEventListener('DOMContentLoaded', () => {
  const school = document.getElementById('school_id');
  const dept   = document.getElementById('department_id');
  const role   = document.querySelector('select[name="role_id"]');

  const urlTpl = @json(route('api.schools.departments', ['school' => '__ID__']));
  const roles  = @json($roles->map(fn($r)=>['id'=>$r->id,'name'=>$r->name]));
  const adminRoleId = (roles.find(r => String(r.name).toLowerCase() === 'admin') || {}).id;

  let controller = null;

  const setDeptState = (disabled, label, optionsHtml = '') => {
    dept.disabled = disabled;
    dept.innerHTML = `<option value="">${label}</option>` + optionsHtml;
  };

  // minimal HTML escape
  function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, s => ({
      '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
    }[s]));
  }

  const isAdmin = () => adminRoleId && String(role.value) === String(adminRoleId);

  const toggleSchoolDept = () => {
    if (isAdmin()) {
      // Admin: school/department not required
      school.value = '';
      school.disabled = true;

      // cancel any in-flight request
      if (controller) controller.abort();
      controller = null;

      setDeptState(true, '-- not required --');
      return true;
    }

    // not admin
    school.disabled = false;
    return false;
  };

  const loadDepartments = async (schoolId) => {
    // if admin -> never load
    if (isAdmin()) return;

    if (!schoolId) {
      setDeptState(true, '-- select school first --');
      return;
    }

    // cancel previous request if any
    if (controller) controller.abort();
    controller = new AbortController();

    setDeptState(true, 'Loading...');

    try {
      const url = urlTpl.replace('__ID__', schoolId);

      const res = await fetch(url, {
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin',
        signal: controller.signal,
      });

      if (!res.ok) throw new Error(`HTTP ${res.status}`);

      const items = await res.json(); // [{id,name},...]

      // IMPORTANT: oldDeptId only makes sense on initial load
      const selectedId = dept.dataset.selectedId || '';

      const options = items.map(d => {
        const selected = selectedId && String(selectedId) === String(d.id) ? ' selected' : '';
        return `<option value="${d.id}"${selected}>${escapeHtml(d.name)}</option>`;
      }).join('');

      setDeptState(false, '-- none --', options);

      // after first successful load, clear dataset to avoid reselecting wrong dept
      dept.dataset.selectedId = '';

    } catch (err) {
      if (err.name === 'AbortError') return;
      console.error('Departments load failed:', err);
      setDeptState(true, '-- error loading departments --');
    }
  };

  // store old dept id for only the first load
  dept.dataset.selectedId = @json(old('department_id'));

  role.addEventListener('change', () => {
    const adminNow = toggleSchoolDept();
    if (!adminNow) loadDepartments(school.value);
  });

  school.addEventListener('change', () => {
    // when school changes, don't keep old dept selection
    dept.dataset.selectedId = '';
    loadDepartments(school.value);
  });

  // init
  const adminNow = toggleSchoolDept();
  if (!adminNow) loadDepartments(school.value);
});
</script>
</x-app-layout>