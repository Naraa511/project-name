<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Хөтөлбөрүүд</h2>
                <p class="mt-1 text-sm text-slate-500">Хөтөлбөрүүдийг харах, хайх, засах болон удирдах хэсэг.</p>
            </div>

            <a href="{{ route('admin.programs.create') }}"
               class="inline-flex items-center justify-center px-5 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600">
                Хөтөлбөр нэмэх
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 dark:bg-gray-900">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

                {{-- SIDEBAR --}}
                
                <aside class="lg:col-span-3">
                    <div class="overflow-hidden bg-white border shadow-lg dark:bg-gray-800 rounded-xl border-gray-200/50">
                        
                        <div class="px-5 py-4 border-b bg-slate-50 border-slate-100">
                            <h3 class="text-sm font-semibold tracking-wide uppercase text-slate-500">
                                Цэс
                            </h3>
                        </div>

                        <nav class="p-2 space-y-1">

                            <a href="{{ route('admin.schools.index') }}"
                            class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                <span>Сургууль</span>
                            </a>

                            <a href="{{ route('admin.departments.index') }}"
                            class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                <span>Тэнхим</span>
                            </a>

                            <a href="{{ route('admin.users.index') }}"
                            class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                <span>Хэрэглэгчид</span>
                            </a>

                            <a href="{{ route('admin.programs.index') }}"
                            class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                <span>Хөтөлбөрүүд</span>
                            </a>

                            <a href="{{ route('department-menus.index') }}"
                            class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                <span>Тэнхимийн цэс</span>
                            </a>

                        </nav>
                    </div>
                </aside>


                {{-- MAIN CONTENT --}}
                <main class="lg:col-span-11">

                    @if(session('success'))
                        <div class="flex items-start gap-3 p-4 mb-6 border border-green-200 bg-green-50 rounded-2xl">
                            <div class="flex items-center justify-center w-8 h-8 text-sm font-bold text-green-700 bg-green-100 rounded-full">
                                ✓
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-green-800">Амжилттай</p>
                                <p class="text-sm text-green-700">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    @php
                        $degreeBadge = function ($name) {
                            $n = strtolower((string) $name);
                            return match (true) {
                                str_contains($n, 'bachelor') || str_contains($n, 'бакалав') => 'bg-sky-100 text-sky-700',
                                str_contains($n, 'master') || str_contains($n, 'магистр') => 'bg-violet-100 text-violet-700',
                                str_contains($n, 'doctor') || str_contains($n, 'phd') || str_contains($n, 'доктор') => 'bg-amber-100 text-amber-700',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        };
                    @endphp

                    <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                        <div class="p-5 border-b bg-slate-50 border-slate-100 sm:p-6">
                            <form method="GET"
                                  action="{{ route('admin.programs.index') }}"
                                  class="flex flex-col gap-4">

                                <div class="grid w-full grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-5">
                                    <div>
                                        <label class="block mb-2 text-sm font-semibold text-slate-700">Хайх</label>
                                        <input
                                            type="text"
                                            name="q"
                                            value="{{ $q }}"
                                            placeholder="Хөтөлбөрийн нэр..."
                                            class="w-full px-4 py-3 text-sm bg-white border text-slate-900 border-slate-200 rounded-2xl placeholder-slate-400 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                        />
                                    </div>

                                    <div>
                                        <label class="block mb-2 text-sm font-semibold text-slate-700">Сургууль</label>
                                        <select
                                            id="filter_school_id"
                                            name="school_id"
                                            class="w-full px-4 py-3 text-sm bg-white border border-slate-200 rounded-2xl text-slate-900 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                        >
                                            <option value="">Бүх сургууль</option>
                                            @foreach($schools as $s)
                                                <option value="{{ $s->id }}" @selected((string)$schoolId === (string)$s->id)>
                                                    {{ $s->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block mb-2 text-sm font-semibold text-slate-700">Тэнхим</label>
                                        <select
                                            id="filter_department_id"
                                            name="department_id"
                                            class="w-full px-4 py-3 text-sm bg-white border border-slate-200 rounded-2xl text-slate-900 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                            {{ $schoolId ? '' : 'disabled' }}
                                        >
                                            <option value="">
                                                {{ $schoolId ? 'Бүх тэнхимүүд' : '-- сургуулиа түрүүлж сонгоно уу --' }}
                                            </option>
                                            @foreach($departments as $d)
                                                <option value="{{ $d->id }}" @selected((string)$deptId === (string)$d->id)>
                                                    {{ $d->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block mb-2 text-sm font-semibold text-slate-700">Боловсролын зэрэг</label>
                                        <select
                                            name="degree_types_id"
                                            class="w-full px-4 py-3 text-sm bg-white border border-slate-200 rounded-2xl text-slate-900 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                        >
                                            <option value="">Бүх зэрэг</option>
                                            @foreach($degreeTypes as $dt)
                                                <option value="{{ $dt->id }}" @selected((string)$degreeId === (string)$dt->id)>
                                                    {{ $dt->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="flex flex-col justify-end gap-3 sm:flex-row xl:items-end">
                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center w-full px-5 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600 xl:w-auto"
                                        >
                                            Хайх
                                        </button>

                                        <a
                                            href="{{ route('admin.programs.index') }}"
                                            class="inline-flex items-center justify-center w-full px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50 xl:w-auto"
                                        >
                                            Арилгах
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="p-5 sm:p-6">
                            {{-- Mobile --}}
                            <div class="space-y-4 lg:hidden">
                                @forelse($programs as $p)
                                    <div class="p-5 transition border shadow-sm rounded-3xl border-slate-200 bg-slate-50/50 hover:shadow-md">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <h3 class="text-base font-semibold truncate text-slate-900">{{ $p->name }}</h3>
                                                <p class="mt-1 text-sm text-slate-500">
                                                    {{ $p->department?->school?->name ?? '—' }} • {{ $p->department?->name ?? '—' }}
                                                </p>
                                            </div>

                                            <span class="shrink-0 inline-flex min-w-[96px] justify-center rounded-full px-3 py-1 text-center text-xs font-semibold {{ $degreeBadge($p->degreeType?->name) }}">
                                                {{ $p->degreeType?->name ?? '—' }}
                                            </span>
                                        </div>

                                        <div class="flex flex-col gap-2 mt-5 sm:flex-row">
                                            <a href="{{ route('admin.programs.edit', $p) }}"
                                               class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-white">
                                                Засах
                                            </a>

                                            <form method="POST" action="{{ route('admin.programs.destroy', $p) }}" class="w-full sm:w-auto">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('Энэ хөтөлбөрийг устгах уу?')"
                                                        class="inline-flex items-center justify-center w-full px-4 py-2.5 text-sm font-semibold text-white transition rounded-2xl bg-rose-500 hover:bg-rose-600">
                                                    Устгах
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-8 text-center border rounded-3xl border-slate-200 bg-slate-50">
                                        <p class="text-sm font-medium text-slate-600">Хөтөлбөр олдсонгүй.</p>
                                    </div>
                                @endforelse
                            </div>

                            {{-- Desktop --}}
                            <div class="hidden lg:block">
                                <div class="overflow-hidden border rounded-3xl border-slate-200">
                                    <div class="overflow-x-auto">
                                        <table class="w-full min-w-[1200px]">
                                            <thead class="bg-slate-50">
                                                <tr class="border-b border-slate-200">
                                                    <th class="px-6 py-4 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Хөтөлбөр</th>
                                                    <th class="px-6 py-4 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Сургууль</th>
                                                    <th class="px-6 py-4 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Тэнхим</th>
                                                    <th class="px-6 py-4 text-xs font-semibold tracking-wider text-center uppercase text-slate-500">Боловсролын зэрэг</th>
                                                    <th class="px-6 py-4 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Үйлдэл</th>
                                                </tr>
                                            </thead>

                                            <tbody class="divide-y divide-slate-100">
                                                @forelse($programs as $p)
                                                    <tr class="transition hover:bg-slate-50/80">
                                                        <td class="px-6 py-4">
                                                            <div class="font-semibold text-slate-800">{{ $p->name }}</div>
                                                        </td>

                                                        <td class="px-6 py-4 text-sm text-slate-700">
                                                            {{ $p->department?->school?->name ?? '—' }}
                                                        </td>

                                                        <td class="px-6 py-4 text-sm text-slate-700">
                                                            {{ $p->department?->name ?? '—' }}
                                                        </td>

                                                        <td class="px-6 py-4 text-center">
                                                            <span class="inline-flex min-w-[110px] justify-center rounded-full px-3 py-1 text-xs font-semibold text-center {{ $degreeBadge($p->degreeType?->name) }}">
                                                                {{ $p->degreeType?->name ?? '—' }}
                                                            </span>
                                                        </td>

                                                        <td class="px-6 py-4">
                                                            <div class="flex items-center gap-2">
                                                                <a href="{{ route('admin.programs.edit', $p) }}"
                                                                   class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-white">
                                                                    Засах
                                                                </a>

                                                                <form method="POST" action="{{ route('admin.programs.destroy', $p) }}">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                            onclick="return confirm('Энэ хөтөлбөрийг устгах уу?')"
                                                                            class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white transition rounded-2xl bg-rose-500 hover:bg-rose-600">
                                                                        Устгах
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                                            Хөтөлбөр олдсонгүй.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6">
                                {{ $programs->links() }}
                            </div>
                        </div>
                    </div>

                </main>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const schoolSelect = document.getElementById('filter_school_id');
        const deptSelect   = document.getElementById('filter_department_id');

        if (!schoolSelect || !deptSelect) return;

        const urlTpl = @json(route('api.schools.departments', ['school' => '__ID__']));
        const selectedDeptId = @json($deptId);

        let controller = null;

        function setDept(disabled, label, optionsHtml = '') {
            deptSelect.disabled = disabled;
            deptSelect.innerHTML = `<option value="">${label}</option>` + optionsHtml;
        }

        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, s => ({
                '&':'&amp;',
                '<':'&lt;',
                '>':'&gt;',
                '"':'&quot;',
                "'":'&#039;'
            }[s]));
        }

        async function loadDepartments(schoolId, keepSelected = false) {
            if (!schoolId) {
                setDept(true, '-- сургуулиа түрүүлж сонгоно уу --');
                return;
            }

            if (controller) controller.abort();
            controller = new AbortController();

            setDept(true, 'Уншиж байна...');

            try {
                const url = urlTpl.replace('__ID__', schoolId);
                const res = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin',
                    signal: controller.signal,
                });

                if (!res.ok) throw new Error(`HTTP ${res.status}`);

                const items = await res.json();

                const options = items.map(d => {
                    const sel = keepSelected && selectedDeptId && String(selectedDeptId) === String(d.id) ? ' selected' : '';
                    return `<option value="${d.id}"${sel}>${escapeHtml(d.name)}</option>`;
                }).join('');

                setDept(false, 'Бүх тэнхимүүд', options);

            } catch (e) {
                if (e.name === 'AbortError') return;
                console.error(e);
                setDept(true, '-- тэнхим ачаалахад алдаа гарлаа --');
            }
        }

        schoolSelect.addEventListener('change', () => {
            deptSelect.value = '';
            loadDepartments(schoolSelect.value, false);
        });

        if (schoolSelect.value) {
            loadDepartments(schoolSelect.value, true);
        } else {
            setDept(true, '-- сургуулиа түрүүлж сонгоно уу --');
        }
    });
    </script>
</x-app-layout>