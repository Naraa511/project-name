<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Хэрэглэгчийн мэдээлэл засах</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white rounded-lg shadow-sm dark:bg-gray-800">
                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    {{-- Username --}}
                    <div>
                        <label class="block mb-1 text-sm">Нэр</label>
                        <input name="name"
                               value="{{ old('name', $user->name) }}"
                               class="w-full px-3 py-2 text-black border rounded">
                        @error('name') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block mb-1 text-sm">Мэйл</label>
                        <input name="email"
                               value="{{ old('email', $user->email) }}"
                               class="w-full px-3 py-2 text-black border rounded">
                        @error('email') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    {{-- Password (optional) --}}
                    <div>
                        <label class="block mb-1 text-sm">
                            Шинэ нууц үг (хэрэв өөрчлөх бол)
                        </label>
                        <input type="password" name="password"
                               class="w-full px-3 py-2 text-black border rounded">
                        @error('password') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                    </div>

                    {{-- Role --}}
                    <div>
                        <label class="block mb-1 text-sm">Хэрэглэгчийн түвшин</label>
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
                        <label class="block mb-1 text-sm">Статус</label>
                        <select name="status"
                                class="w-full px-3 py-2 text-black border rounded">
                            @foreach(['active','inactive'] as $s)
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
                            <label class="block mb-1 text-sm">Сургууль</label>
                            <select id="school_id"
                                    name="school_id"
                                    class="w-full px-3 py-2 text-black border rounded">
                                <option value="">-- - --</option>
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
                            <label class="block mb-1 text-sm">Тэнхим</label>
                            <select id="department_id"
                                    name="department_id"
                                    class="w-full px-3 py-2 text-black border rounded"
                                    disabled>
                                <option value="">-- сургуулиа түрүүлж сонгоно уу --</option>
                            </select>
                            @error('department_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex gap-2">
                        <button class="px-4 py-2 text-white bg-indigo-600 rounded">
                            Шинэчлэх
                        </button>
                        <a class="px-4 py-2 bg-gray-200 rounded"
                           href="{{ route('admin.users.index') }}">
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
    const roleSelect = document.getElementById('role_id');
    const schoolSelect = document.getElementById('school_id');
    const deptSelect = document.getElementById('department_id');

    if (!roleSelect || !schoolSelect || !deptSelect) return;

    const oldDepartmentId = @json(old('department_id', $user->department_id));
    const roles = @json($roles->map(fn($r) => ['id' => $r->id, 'name' => $r->name]));
    const urlTemplate = @json(route('api.schools.departments', ['school' => '__id__']));

    const adminRoleId = (roles.find(r => String(r.name).toLowerCase() === 'admin') || {}).id;

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, s => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[s]));
    }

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

        try {
            const url = urlTemplate.replace('__id__', schoolId);

            const res = await fetch(url, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });

            if (!res.ok) {
                throw new Error(`HTTP ${res.status}`);
            }

            const departments = await res.json();

            deptSelect.disabled = false;
            deptSelect.innerHTML =
                `<option value="">-- - --</option>` +
                departments.map(d => {
                    const selected = oldDepartmentId && String(oldDepartmentId) === String(d.id)
                        ? ' selected'
                        : '';
                    return `<option value="${d.id}"${selected}>${escapeHtml(d.name)}</option>`;
                }).join('');

        } catch (e) {
            console.error('Тэнхимийг татахал алдаа гарлаа:', e);
            setDeptDisabled('-- тэнхимийг татахал алдаа гарлаа --');
        }
    }

    function handleRoleChange() {
        const isAdmin = adminRoleId && String(roleSelect.value) === String(adminRoleId);

        schoolSelect.disabled = isAdmin;

        if (isAdmin) {
            schoolSelect.value = '';
            setDeptDisabled('-- - --');
        } else {
            loadDepartments(schoolSelect.value);
        }
    }

    roleSelect.addEventListener('change', handleRoleChange);

    schoolSelect.addEventListener('change', () => {
        loadDepartments(schoolSelect.value);
    });

    handleRoleChange();
});
</script>

</x-app-layout>