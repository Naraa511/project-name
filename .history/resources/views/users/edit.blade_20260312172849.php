<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Хэрэглэгчийн мэдээлэл засах</h2>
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
                    <div class="p-6 shadow-sm bg-gradient-to-br from-amber-500 to-orange-500 rounded-3xl">
                        <h3 class="text-xl font-semibold text-white">Хэрэглэгчийн мэдээлэл шинэчлэх</h3>

                        <p class="mt-3 text-sm leading-6 text-white/90">
                            Хэрэглэгчийн нэр, мэйл, түвшин, статус болон харьяалах нэгжийн мэдээллийг шинэчилнэ.
                        </p>

                        <div class="pt-5 mt-5 space-y-3 text-sm border-t border-white/20 text-white/90">
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">1</span>
                                <span>Хэрэглэгчийн үндсэн мэдээллийг засна.</span>
                            </div>
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">2</span>
                                <span>Тэнхимийн эрхлэгч бол сургууль, тэнхимийг сонгоно.</span>
                            </div>
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">3</span>
                                <span>Админ бол сургууль, тэнхим сонгохгүй.</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right form panel --}}
                <div class="lg:col-span-2">
                    <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                        <div class="px-6 py-5 border-b bg-slate-50 border-slate-100 sm:px-8">
                            <h3 class="text-lg font-semibold text-slate-800">Хэрэглэгчийн мэдээлэл</h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Доорх талбаруудыг засварлаад хадгална уу.
                            </p>
                        </div>

                        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="px-6 py-6 space-y-6 sm:px-8">
                            @csrf
                            @method('PUT')

                            <x-form.field
                                name="name"
                                label="Нэр"
                                :required="true"
                                :error="$errors->first('name')"
                            >
                                <x-form.input
                                    name="name"
                                    type="text"
                                    :value="$user->name"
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
                                    :value="$user->email"
                                    placeholder="example@email.com"
                                />
                            </x-form.field>

                            <x-form.field
                                name="password"
                                label="Шинэ нууц үг"
                                :error="$errors->first('password')"
                                hint="Нууц үгийг өөрчлөхгүй бол хоосон үлдээнэ үү."
                            >
                                <x-form.input
                                    name="password"
                                    type="password"
                                    placeholder="Шинэ нууц үг"
                                />
                            </x-form.field>

                            <x-form.field
                                name="role_id"
                                label="Хэрэглэгчийн түвшин"
                                :required="true"
                                :error="$errors->first('role_id')"
                            >
                                <x-form.select name="role_id" id="role_id">
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}" @selected(old('role_id', $user->role_id) == $role->id)>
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
                                        <option value="{{ $s }}" @selected(old('status', $user->status) == $s)>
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
                                            <option value="{{ $school->id }}" @selected(old('school_id', $user->school_id) == $school->id)>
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
                                        <option value="">-- сургуулиа түрүүлж сонгоно уу --</option>
                                    </x-form.select>
                                </x-form.field>
                            </div>

                            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center sm:justify-end">
                                <a href="{{ route('admin.users.index') }}"
                                   class="inline-flex items-center justify-center px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50">
                                    Болих
                                </a>

                                <button type="submit"
                                        class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-amber-500 hover:bg-amber-600">
                                    Шинэчлэх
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
        const roleSelect = document.getElementById('role_id');
        const schoolSelect = document.getElementById('school_id');
        const deptSelect = document.getElementById('department_id');

        if (!roleSelect || !schoolSelect || !deptSelect) return;

        const selectedDepartmentId = @json(old('department_id', $user->department_id));
        const roles = @json($roles->map(fn($r) => ['id' => $r->id, 'name' => $r->name]));
        const urlTemplate = @json(route('api.schools.departments', ['school' => '__id__']));

        const adminRoleId = (roles.find(r => String(r.name).toLowerCase() === 'admin') || {}).id;

        let controller = null;

        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, s => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[s]));
        }

        function setDeptState(disabled, message, optionsHtml = '') {
            deptSelect.disabled = disabled;
            deptSelect.innerHTML = `<option value="">${message}</option>` + optionsHtml;
        }

        async function loadDepartments(schoolId) {
            if (!schoolId) {
                setDeptState(true, '-- сургуулиа түрүүлж сонгоно уу --');
                return;
            }

            if (controller) controller.abort();
            controller = new AbortController();

            setDeptState(true, 'Уншиж байна...');

            try {
                const url = urlTemplate.replace('__id__', schoolId);

                const res = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin',
                    signal: controller.signal,
                });

                if (!res.ok) {
                    throw new Error(`HTTP ${res.status}`);
                }

                const departments = await res.json();

                const options = departments.map(d => {
                    const selected = selectedDepartmentId && String(selectedDepartmentId) === String(d.id)
                        ? ' selected'
                        : '';
                    return `<option value="${d.id}"${selected}>${escapeHtml(d.name)}</option>`;
                }).join('');

                setDeptState(false, '-- сонгох --', options);

            } catch (e) {
                if (e.name === 'AbortError') return;
                console.error('Тэнхим ачаалахад алдаа гарлаа:', e);
                setDeptState(true, '-- тэнхим ачаалахад алдаа гарлаа --');
            }
        }

        function handleRoleChange() {
            const isAdmin = adminRoleId && String(roleSelect.value) === String(adminRoleId);

            if (isAdmin) {
                schoolSelect.value = '';
                schoolSelect.disabled = true;
                setDeptState(true, '-- сонгохгүй --');
            } else {
                schoolSelect.disabled = false;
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