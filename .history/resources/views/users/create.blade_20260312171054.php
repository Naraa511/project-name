<x-app-layout>
    <x-slot name="header">
        
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Хэрэглэгч нэмэх</h2>
            </div>

            <a href="{{ route('admin.users.index') }}"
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
                        <h3 class="text-xl font-semibold text-white">Шинэ хэрэглэгч нэмэх</h3>

                        <div class="pt-5 mt-5 space-y-3 text-sm border-t border-white/20 text-white/90">
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">2</span>
                                <span>Хэрэглэгчийг тэнхимийн эрхлэгчээр бүртгэх бол заавал сургууль, тэнхимийг нь сонгох хэрэгтэй.</span>
                            </div>
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">3</span>
                                <span>Хэрэглэгчийг админаар бүртгэж буй тохиолдолд сургууль, тэнхимийг сонгох хэрэггүй.</span>
                            </div>
                        </div>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block mb-1 text-sm">Нэр</label>
                        <input name="name" value="{{ old('name') }}" class="w-full px-3 py-2 text-black border rounded">
                        @error('name') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Мэйл</label>
                        <input name="email" value="{{ old('email') }}" class="w-full px-3 py-2 text-black border rounded">
                        @error('email') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Нууц үг</label>
                        <input type="password" name="password" class="w-full px-3 py-2 text-black border rounded">
                        @error('password') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Хэрэглэгчийн түвшин</label>
                        <select name="role_id" class="w-full px-3 py-2 text-black border rounded">
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->name }}</option>
                            @endforeach
                        </select>
                        @error('role_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 text-sm">Статус</label>
                        <select name="status" class="w-full px-3 py-2 text-black border rounded">
                            @foreach(['active','inactive'] as $s)
                                <option value="{{ $s }}" @selected(old('status','active') == $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                        @error('status') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block mb-1 text-sm">School</label>
                            <select id="school_id" name="school_id" class="w-full px-3 py-2 text-black border rounded">
                                <option value="">-- - --</option>
                                @foreach($schools as $school)
                                    <option value="{{ $school->id }}" @selected(old('school_id') == $school->id)>
                                        {{ $school->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('school_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block mb-1 text-sm">Тэнхим</label>
                            <select id="department_id" name="department_id" class="w-full px-3 py-2 text-black border rounded" disabled>
                                <option value="">-- сургуулиа эхлээд сонгоно уу --</option>
                            </select>
                            @error('department_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button class="px-4 py-2 text-white bg-indigo-600 rounded">Хадгалах</button>
                        <a class="px-4 py-2 bg-gray-200 rounded" href="{{ route('admin.users.index') }}">Буцах</a>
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

  // хамгаалалт: form дээр эдгээр байхгүй бол JS ажиллуулахгүй
  if (!school || !dept || !role) return;

  const urlTpl = @json(route('api.schools.departments', ['school' => '__ID__']));
  const roles  = @json($roles->map(fn($r)=>['id'=>$r->id,'name'=>$r->name]));
  const adminRoleId = (roles.find(r => String(r.name).toLowerCase() === 'admin') || {}).id;

  let controller = null;

  const setDeptState = (disabled, label, optionsHtml = '') => {
    dept.disabled = disabled;
    dept.innerHTML = `<option value="">${label}</option>` + optionsHtml;
  };

  function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, s => ({
      '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
    }[s]));
  }

  const isAdmin = () => adminRoleId && String(role.value) === String(adminRoleId);

  const toggleSchoolDept = () => {
    if (isAdmin()) {
      // Admin: school/department ашиглахгүй (өөр admin нэмэх үед)
      school.value = '';
      school.disabled = true;

      if (controller) controller.abort();
      controller = null;

      setDeptState(true, '-- - --');
      return true;
    }

    // Teacher: school сонгож department сонгоно
    school.disabled = false;
    return false;
  };

  const loadDepartments = async (schoolId) => {
    if (isAdmin()) return;

    if (!schoolId) {
      setDeptState(true, '-- сургуулиа түрүүлж сонгоно уу --');
      return;
    }

    if (controller) controller.abort();
    controller = new AbortController();

    setDeptState(true, 'Уншиж байна...');

    try {
      const url = urlTpl.replace('__ID__', schoolId);

      const res = await fetch(url, {
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin',
        signal: controller.signal,
      });

      if (!res.ok) throw new Error(`HTTP ${res.status}`);

      const items = await res.json(); // [{id,name},...]

      const selectedId = dept.dataset.selectedId || '';

      const options = items.map(d => {
        const selected = selectedId && String(selectedId) === String(d.id) ? ' selected' : '';
        return `<option value="${d.id}"${selected}>${escapeHtml(d.name)}</option>`;
      }).join('');

      setDeptState(false, '-- select --', options);

      // нэг удаа old dept тохируулсны дараа дахин ашиглахгүй
      dept.dataset.selectedId = '';

    } catch (err) {
      if (err.name === 'AbortError') return;
      console.error('Departments load failed:', err);
      setDeptState(true, '-- error loading departments --');
    }
  };

  // validation fail болоод буцаад ирэхэд department сонголтыг хадгална
  dept.dataset.selectedId = @json(old('department_id'));

  role.addEventListener('change', () => {
    const adminNow = toggleSchoolDept();
    if (!adminNow) loadDepartments(school.value);
  });

  school.addEventListener('change', () => {
    dept.dataset.selectedId = ''; // school солигдоход хуучин dept хэрэггүй
    loadDepartments(school.value);
  });

  // init
  const adminNow = toggleSchoolDept();
  if (!adminNow) loadDepartments(school.value);
});
</script>
</x-app-layout>