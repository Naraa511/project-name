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

                <div class="lg:col-span-1">
                    <div class="p-6 shadow-sm bg-gradient-to-br from-sky-500 to-cyan-500 rounded-3xl">
                        <h3 class="text-xl font-semibold text-white">Шинэ хэрэглэгч нэмэх</h3>

                        <div class="pt-5 mt-5 space-y-3 text-sm border-t border-white/20 text-white/90">
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">1</span>
                                <span>Хэрэглэгчийн үндсэн мэдээллийг бөглөнө.</span>
                            </div>
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">2</span>
                                <span>Хэрэглэгчийг тэнхимийн эрхлэгчээр бүртгэх бол заавал сургууль, тэнхимийг сонгоно.</span>
                            </div>
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">3</span>
                                <span>Хэрэглэгчийг админаар бүртгэж буй бол сургууль, тэнхим сонгохгүй.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                        <div class="px-6 py-5 border-b bg-slate-50 border-slate-100 sm:px-8">
                            <h3 class="text-lg font-semibold text-slate-800">Хэрэглэгчийн мэдээлэл</h3>
                            <p class="mt-1 text-sm text-slate-500">Доорх талбаруудыг бөглөөд хадгална уу.</p>
                        </div>

                        <form method="POST" action="{{ route('admin.users.store') }}" class="px-6 py-6 space-y-6 sm:px-8">
                            @csrf

                            <x-form.field
                                name="name"
                                label="Нэр"
                                :required="true"
                                :error="$errors->first('name')"
                            >
                                <x-form.input
                                    name="name"
                                    type="text"
                                    :value="old('name')"
                                    placeholder="Хэрэглэгчийн нэр"
                                />
                            </x-form.field>

                            <x-form.field
                                name="email"
                                label="Мэйл"
                                :required="true"
                                :error="$errors->first('email')"
                            >
                                <x-form.input
                                    name="email"
                                    type="email"
                                    :value="old('email')"
                                    placeholder="example@email.com"
                                />
                            </x-form.field>

                            <x-form.field
                                name="password"
                                label="Нууц үг"
                                :required="true"
                                :error="$errors->first('password')"
                            >
                                <x-form.input
                                    name="password"
                                    type="password"
                                    placeholder="Нууц үг"
                                />
                            </x-form.field>

                            <x-form.field
                                name="role_id"
                                label="Хэрэглэгчийн түвшин"
                                :required="true"
                                :error="$errors->first('role_id')"
                            >
                                <x-form.select name="role_id">
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </x-form.select>
                            </x-form.field>

                            <x-form.field
                                name="status"
                                label="Статус"
                                :required="true"
                                :error="$errors->first('status')"
                            >
                                <x-form.select name="status">
                                    @foreach(['active', 'inactive'] as $s)
                                        <option value="{{ $s }}" @selected(old('status', 'active') == $s)>
                                            {{ ucfirst($s) }}
                                        </option>
                                    @endforeach
                                </x-form.select>
                            </x-form.field>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <x-form.field
                                    name="school_id"
                                    label="Сургууль"
                                    :error="$errors->first('school_id')"
                                >
                                    <x-form.select id="school_id" name="school_id">
                                        <option value="">-- сонгох --</option>
                                        @foreach($schools as $school)
                                            <option value="{{ $school->id }}" @selected(old('school_id') == $school->id)>
                                                {{ $school->name }}
                                            </option>
                                        @endforeach
                                    </x-form.select>
                                </x-form.field>

                                <x-form.field
                                    name="department_id"
                                    label="Тэнхим"
                                    :error="$errors->first('department_id')"
                                >
                                    <x-form.select id="department_id" name="department_id" disabled>
                                        <option value="">-- сургуулиа эхлээд сонгоно уу --</option>
                                    </x-form.select>
                                </x-form.field>
                            </div>

                            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center sm:justify-end">
                                <a href="{{ route('admin.users.index') }}"
                                   class="inline-flex items-center justify-center px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50">
                                    Болих
                                </a>

                                <button type="submit"
                                        class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600">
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
        const school = document.getElementById('school_id');
        const dept   = document.getElementById('department_id');
        const role   = document.querySelector('select[name="role_id"]');

        if (!school || !dept || !role) return;

        const urlTpl = @json(route('api.schools.departments', ['school' => '__ID__']));
        const roles  = @json($roles->map(fn($r) => ['id' => $r->id, 'name' => $r->name]));
        const adminRoleId = (roles.find(r => String(r.name).toLowerCase() === 'admin') || {}).id;

        let controller = null;

        const setDeptState = (disabled, label, optionsHtml = '') => {
            dept.disabled = disabled;
            dept.innerHTML = `<option value="">${label}</option>` + optionsHtml;
        };

        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, s => ({
                '&':'&amp;',
                '<':'&lt;',
                '>':'&gt;',
                '"':'&quot;',
                "'":'&#039;'
            }[s]));
        }

        const isAdmin = () => adminRoleId && String(role.value) === String(adminRoleId);

        const toggleSchoolDept = () => {
            if (isAdmin()) {
                school.value = '';
                school.disabled = true;

                if (controller) controller.abort();
                controller = null;

                setDeptState(true, '-- сонгохгүй --');
                return true;
            }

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

                const items = await res.json();
                const selectedId = dept.dataset.selectedId || '';

                const options = items.map(d => {
                    const selected = selectedId && String(selectedId) === String(d.id) ? ' selected' : '';
                    return `<option value="${d.id}"${selected}>${escapeHtml(d.name)}</option>`;
                }).join('');

                setDeptState(false, '-- сонгох --', options);
                dept.dataset.selectedId = '';

            } catch (err) {
                if (err.name === 'AbortError') return;
                console.error('Departments load failed:', err);
                setDeptState(true, '-- ачааллахад алдаа гарлаа --');
            }
        };

        dept.dataset.selectedId = @json(old('department_id'));

        role.addEventListener('change', () => {
            const adminNow = toggleSchoolDept();
            if (!adminNow) loadDepartments(school.value);
        });

        school.addEventListener('change', () => {
            dept.dataset.selectedId = '';
            loadDepartments(school.value);
        });

        const adminNow = toggleSchoolDept();
        if (!adminNow) loadDepartments(school.value);
    });
    </script>
</x-app-layout>