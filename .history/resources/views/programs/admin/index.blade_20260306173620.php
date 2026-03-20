<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold">Хөтөлбөрүүд</h2>
            <a class="px-4 py-2 text-white bg-indigo-600 rounded" href="{{ route('admin.programs.create') }}">
                Хөтөлбөр нэмэх
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="p-3 mb-4 text-green-800 bg-green-100 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @php
                $degreeBadge = function ($name) {
                    $n = strtolower((string)$name);
                    return match (true) {
                        str_contains($n, 'bachelor') || str_contains($n, 'бакалав') =>
                            'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-200',
                        str_contains($n, 'master') || str_contains($n, 'магистр') =>
                            'bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-200',
                        str_contains($n, 'doctor') || str_contains($n, 'phd') || str_contains($n, 'доктор') =>
                            'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200',
                        default =>
                            'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200',
                    };
                };
            @endphp

            <div class="bg-white rounded-lg shadow-sm dark:bg-gray-800">
                <div class="p-4 sm:p-6">

                    {{-- Filters --}}
                    <form method="GET" action="{{ route('admin.programs.index') }}"
                          class="grid grid-cols-1 gap-3 mb-5 lg:grid-cols-12 lg:items-end">
                        <div class="lg:col-span-4">
                            <label class="block mb-1 text-sm text-gray-600 dark:text-gray-300">Хайх</label>
                            <input name="q" value="{{ $q }}" placeholder="Хөтөлбөрийн нэр..."
                                   class="w-full px-3 py-2 text-black border rounded">
                        </div>

                        <div class="lg:col-span-3">
                            <label class="block mb-1 text-sm text-gray-600 dark:text-gray-300">Сургууль</label>
                            <select id="filter_school_id" name="school_id" class="w-full px-3 py-2 text-black border rounded">
                                <option value="">Бүх сургууль</option>
                                @foreach($schools as $s)
                                    <option value="{{ $s->id }}" @selected((string)$schoolId === (string)$s->id)>
                                        {{ $s->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="lg:col-span-3">
                            <label class="block mb-1 text-sm text-gray-600 dark:text-gray-300">Тэнхим</label>
                            <select id="filter_department_id" name="department_id" class="w-full px-3 py-2 text-black border rounded" {{ $schoolId ? '' : 'disabled' }}>
                                <option value="">{{ $schoolId ? 'Бүх тэнхимүүд' : '-- сургуулиа түрүүлж сонгоно уу --' }}</option>
                                @foreach($departments as $d)
                                    <option value="{{ $d->id }}" @selected((string)$deptId === (string)$d->id)>
                                        {{ $d->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="lg:col-span-2">
                            <label class="block mb-1 text-sm text-gray-600 dark:text-gray-300">Боловсролын зэрэг</label>
                            <select name="degree_types_id" class="w-full px-3 py-2 text-black border rounded">
                                <option value="">Бүх зэрэг</option>
                                @foreach($degreeTypes as $dt)
                                    <option value="{{ $dt->id }}" @selected((string)$degreeId === (string)$dt->id)>
                                        {{ $dt->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex gap-2 lg:col-span-12">
                            <button class="px-4 py-2 text-white bg-indigo-600 rounded">Хайх</button>
                            <a class="px-4 py-2 bg-gray-200 rounded" href="{{ route('admin.programs.index') }}">Арилгах</a>
                        </div>
                    </form>

                    {{-- Mobile cards --}}
                    <div class="space-y-3 md:hidden">
                        @forelse($programs as $p)
                            <div class="p-4 border border-gray-200 rounded-lg dark:border-gray-700">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div class="text-base font-semibold text-gray-900 dark:text-gray-100">
                                            {{ $p->name }}
                                        </div>
                                        <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">
                                            {{ $p->department?->school?->name ?? '—' }} • {{ $p->department?->name ?? '—' }}
                                        </div>
                                    </div>

                                    <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-medium {{ $degreeBadge($p->degreeType?->name) }}">
                                        {{ $p->degreeType?->name ?? '—' }}
                                    </span>
                                </div>

                                <div class="flex flex-col gap-2 mt-4 sm:flex-row">
                                    <a class="inline-flex items-center justify-center px-3 py-2 text-sm bg-gray-200 rounded dark:bg-gray-700 dark:text-gray-100"
                                       href="{{ route('admin.programs.edit', $p) }}">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.programs.destroy', $p) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="inline-flex items-center justify-center w-full px-3 py-2 text-sm text-white bg-red-600 rounded"
                                                onclick="return confirm('Delete?')">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="p-4 text-gray-700 rounded bg-gray-50 dark:bg-gray-900/20 dark:text-gray-200">
                                Хөтөлбөр олдсонгүй.
                            </div>
                        @endforelse
                    </div>

                    {{-- Desktop table --}}
                    <div class="hidden md:block">
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="text-left text-gray-600 dark:text-gray-300">
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <th class="py-3 pr-4">Хөтөлбөр</th>
                                    <th class="py-3 pr-4">Сургууль</th>
                                    <th class="py-3 pr-4">Тэнхим</th>
                                    <th class="py-3 pr-4">Боловсролын зэрэг</th>
                                    <th class="w-56 py-3">Үйлдлүүд</th>
                                </tr>
                                </thead>

                                <tbody class="text-gray-900 dark:text-gray-100">
                                @forelse($programs as $p)
                                    <tr class="border-b border-gray-100 dark:border-gray-700">
                                        <td class="py-3 pr-4 font-medium">{{ $p->name }}</td>
                                        <td class="py-3 pr-4">{{ $p->department?->school?->name ?? '—' }}</td>
                                        <td class="py-3 pr-4">{{ $p->department?->name ?? '—' }}</td>
                                        <td class="py-3 pr-4">
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $degreeBadge($p->degreeType?->name) }}">
                                                {{ $p->degreeType?->name ?? '—' }}
                                            </span>
                                        </td>
                                        <td class="py-3">
                                            <div class="flex gap-2">
                                                <a class="px-3 py-1 bg-gray-200 rounded dark:bg-gray-700 dark:text-gray-100"
                                                   href="{{ route('admin.programs.edit', $p) }}">
                                                        Засах
                                                </a>
                                                <form method="POST" action="{{ route('admin.programs.destroy', $p) }}">
                                                    @csrf @method('DELETE')
                                                    <button class="px-3 py-1 text-white bg-red-600 rounded"
                                                            onclick="return confirm('Устгах уу?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-6 text-center text-gray-500 dark:text-gray-300">
                                            Хөтөлбөр олдсонгүй.
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-4">
                        {{ $programs->links() }}
                    </div>

                </div>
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
            '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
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

            const items = await res.json(); // [{id,name},...]

            const options = items.map(d => {
                const sel = keepSelected && selectedDeptId && String(selectedDeptId) === String(d.id) ? ' selected' : '';
                return `<option value="${d.id}"${sel}>${escapeHtml(d.name)}</option>`;
            }).join('');

            setDept(false, 'Бүх тэнхимүүд', options);

        } catch (e) {
            if (e.name === 'AbortError') return;
            console.error(e);
            setDept(true, '-- error loading departments --');
        }
    }

    // school өөрчлөгдөх үед: dept reset хийгээд дахин татна
    schoolSelect.addEventListener('change', () => {
        // school солигдоход хуучин department filter-ийг арилгана
        deptSelect.value = '';
        loadDepartments(schoolSelect.value, false);
    });

    // эхний load дээр: хэрвээ school сонгогдсон байвал departments-ийг refresh хийе
    if (schoolSelect.value) {
        loadDepartments(schoolSelect.value, true);
    } else {
        setDept(true, '-- сургуулиа түрүүлж сонгоно уу --');
    }
});
</script>
</x-app-layout>