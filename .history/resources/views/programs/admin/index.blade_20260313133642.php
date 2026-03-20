<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-slate-800">
                    Хөтөлбөрүүд
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Хөтөлбөрүүдийг харах, хайх, засах болон удирдах хэсэг.
                </p>
            </div>

            <a href="{{ route('admin.programs.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 text-sm font-semibold text-white transition-all duration-200 shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600 hover:shadow-md">
                <span class="text-base">＋</span>
                <span>Хөтөлбөр нэмэх</span>
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen py-10 bg-slate-50/70">
        <div class="max-w-full px-4 mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="flex items-start gap-3 p-4 mb-6 border shadow-sm border-emerald-200 bg-emerald-50 rounded-2xl">
                    <div class="flex items-center justify-center w-8 h-8 text-sm font-bold rounded-full bg-emerald-100 text-emerald-700">
                        ✓
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-emerald-800">Амжилттай</p>
                        <p class="text-sm text-emerald-700">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @php
                $degreeBadge = function ($name) {
                    $n = strtolower((string) $name);
                    return match (true) {
                        str_contains($n, 'bachelor') || str_contains($n, 'бакалав') => 'bg-sky-100 text-sky-700 ring-sky-200',
                        str_contains($n, 'master') || str_contains($n, 'магистр') => 'bg-violet-100 text-violet-700 ring-violet-200',
                        str_contains($n, 'doctor') || str_contains($n, 'phd') || str_contains($n, 'доктор') => 'bg-amber-100 text-amber-700 ring-amber-200',
                        default => 'bg-slate-100 text-slate-700 ring-slate-200',
                    };
                };
            @endphp

            <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">

                {{-- Filter --}}
                <div class="p-6 border-b bg-gradient-to-r from-slate-50 to-white border-slate-200">
                    <div class="mb-5">
                        <h3 class="text-base font-semibold text-slate-800">Шүүлтүүр ба хайлт</h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Хөтөлбөрүүдийг нэр, сургууль, тэнхим болон боловсролын зэргээр шүүнэ.
                        </p>
                    </div>

                    <form method="GET"
                          action="{{ route('admin.programs.index') }}"
                          class="flex flex-col gap-4">

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-5">
                            <div>
                                <label class="block mb-2 text-sm font-semibold text-slate-700">Хайх</label>
                                <input
                                    type="text"
                                    name="q"
                                    value="{{ $q }}"
                                    placeholder="Хөтөлбөрийн нэр..."
                                    class="w-full px-4 py-3 text-sm transition bg-white border rounded-2xl text-slate-900 border-slate-200 placeholder-slate-400 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                />
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-semibold text-slate-700">Сургууль</label>
                                <select
                                    id="filter_school_id"
                                    name="school_id"
                                    class="w-full px-4 py-3 text-sm transition bg-white border rounded-2xl text-slate-900 border-slate-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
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
                                    class="w-full px-4 py-3 text-sm transition bg-white border rounded-2xl text-slate-900 border-slate-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-100 disabled:bg-slate-100 disabled:text-slate-400"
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
                                    class="w-full px-4 py-3 text-sm transition bg-white border rounded-2xl text-slate-900 border-slate-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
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
                                    class="inline-flex items-center justify-center w-full px-5 py-3 text-sm font-semibold text-white transition-all duration-200 shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600 hover:shadow-md xl:w-auto"
                                >
                                    Хайх
                                </button>

                                <a
                                    href="{{ route('admin.programs.index') }}"
                                    class="inline-flex items-center justify-center w-full px-5 py-3 text-sm font-medium transition bg-white border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50 xl:w-auto"
                                >
                                    Арилгах
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Content --}}
                <div class="p-5 sm:p-6">

                    {{-- Mobile --}}
                    <div class="space-y-4 lg:hidden">
                        @forelse($programs as $p)
                            <div class="p-5 transition-all duration-200 bg-white border shadow-sm rounded-3xl border-slate-200 hover:shadow-md hover:border-slate-300">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h3 class="text-base font-bold truncate text-slate-900">
                                            {{ $p->name }}
                                        </h3>
                                        <p class="mt-2 text-sm text-slate-500">
                                            {{ $p->department?->school?->name ?? '—' }}
                                        </p>
                                        <p class="text-sm text-slate-500">
                                            {{ $p->department?->name ?? '—' }}
                                        </p>
                                    </div>

                                    <span class="shrink-0 inline-flex min-w-[100px] justify-center rounded-full px-3 py-1 text-center text-xs font-semibold ring-1 {{ $degreeBadge($p->degreeType?->name) }}">
                                        {{ $p->degreeType?->name ?? '—' }}
                                    </span>
                                </div>

                                <div class="flex flex-col gap-2 mt-5 sm:flex-row">
                                    <a href="{{ route('admin.programs.edit', $p) }}"
                                       class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium transition bg-white border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50">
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
                            <div class="p-10 text-center bg-white border shadow-sm rounded-3xl border-slate-200">
                                <div class="flex items-center justify-center mx-auto mb-4 rounded-full w-14 h-14 bg-slate-100 text-slate-400">
                                    <span class="text-xl">⌕</span>
                                </div>
                                <p class="text-base font-semibold text-slate-700">Хөтөлбөр олдсонгүй</p>
                                <p class="mt-1 text-sm text-slate-500">Хайлтын нөхцөлөө өөрчлөөд дахин оролдоно уу.</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Desktop --}}
                    <div class="hidden lg:block">
                        <div class="overflow-hidden bg-white border rounded-3xl border-slate-200">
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
                                            <tr class="transition duration-150 hover:bg-slate-50">
                                                <td class="px-6 py-5">
                                                    <div class="font-semibold text-slate-800">
                                                        {{ $p->name }}
                                                    </div>
                                                </td>

                                                <td class="px-6 py-5 text-sm text-slate-700">
                                                    {{ $p->department?->school?->name ?? '—' }}
                                                </td>

                                                <td class="px-6 py-5 text-sm text-slate-700">
                                                    {{ $p->department?->name ?? '—' }}
                                                </td>

                                                <td class="px-6 py-5 text-center">
                                                    <span class="inline-flex min-w-[120px] justify-center rounded-full px-3 py-1 text-xs font-semibold ring-1 {{ $degreeBadge($p->degreeType?->name) }}">
                                                        {{ $p->degreeType?->name ?? '—' }}
                                                    </span>
                                                </td>

                                                <td class="px-6 py-5">
                                                    <div class="flex items-center gap-2">
                                                        <a href="{{ route('admin.programs.edit', $p) }}"
                                                           class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium transition bg-white border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50">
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
                                                <td colspan="5" class="px-6 text-center py-14">
                                                    <div class="flex flex-col items-center justify-center">
                                                        <div class="flex items-center justify-center mb-4 rounded-full w-14 h-14 bg-slate-100 text-slate-400">
                                                            <span class="text-xl">⌕</span>
                                                        </div>
                                                        <p class="text-base font-semibold text-slate-700">Хөтөлбөр олдсонгүй</p>
                                                        <p class="mt-1 text-sm text-slate-500">Хайлтын нөхцөлөө өөрчлөөд дахин оролдоно уу.</p>
                                                    </div>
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
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const schoolSelect = document.getElementById('filter_school_id');
            const deptSelect = document.getElementById('filter_department_id');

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
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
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