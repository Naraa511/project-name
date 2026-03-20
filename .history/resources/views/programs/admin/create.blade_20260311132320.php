<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Хөтөлбөр нэмэх</h2>
                <p class="text-sm text-slate-500">Шинэ хөтөлбөрийн мэдээллийг оруулж хадгална.</p>
            </div>

            <a href="{{ route('admin.programs.index') }}"
               class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium transition border rounded-xl border-slate-200 text-slate-700 hover:bg-slate-50">
                Буцах
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl px-4 mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                {{-- Left info panel --}}
                <div class="lg:col-span-1">
                    <div class="p-6 shadow-sm bg-gradient-to-br from-indigo-500 to-sky-500 rounded-3xl">
                        <h3 class="text-xl font-semibold text-white">Шинэ хөтөлбөр үүсгэх</h3>
                        <p class="mt-3 text-sm leading-6 text-white/90">
                            Сургууль, тэнхим, боловсролын зэрэг болон хөтөлбөрийн нэрийг зөв оруулснаар мэдээлэл зөв хадгалагдана.
                        </p>

                        <div class="pt-5 mt-5 space-y-3 text-sm border-t border-white/20 text-white/90">
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">1</span>
                                <span>Эхлээд сургуулиа сонгоно</span>
                            </div>
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">2</span>
                                <span>Дараа нь тэнхимээ сонгоно</span>
                            </div>
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">3</span>
                                <span>Боловсролын зэргээ тохируулна</span>
                            </div>
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">4</span>
                                <span>Хөтөлбөрийн нэр, тайлбараа бөглөөд хадгална</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Form panel --}}
                <div class="lg:col-span-2">
                    <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                        <div class="px-6 py-5 border-b bg-slate-50 border-slate-100 sm:px-8">
                            <h3 class="text-lg font-semibold text-slate-800">Хөтөлбөрийн мэдээлэл</h3>
                            <p class="mt-1 text-sm text-slate-500">Доорх талбаруудыг бөглөөд хадгална уу.</p>
                        </div>

                        <form method="POST" action="{{ route('admin.programs.store') }}" class="px-6 py-6 space-y-6 sm:px-8">
                            @csrf

                            <div class="grid gap-6 md:grid-cols-2">
                                <div>
                                    <label class="block mb-2 text-sm font-semibold text-slate-700">Сургууль</label>
                                    <select
                                        id="school_id"
                                        name="school_id"
                                        class="w-full px-4 py-3 text-sm transition bg-white border rounded-2xl border-slate-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                    >
                                        <option value="">-- сонгох --</option>
                                        @foreach($schools as $s)
                                            <option value="{{ $s->id }}" @selected(old('school_id') == $s->id)>
                                                {{ $s->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('school_id')
                                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block mb-2 text-sm font-semibold text-slate-700">Тэнхим</label>
                                    <select
                                        id="department_id"
                                        name="department_id"
                                        class="w-full px-4 py-3 text-sm text-black transition bg-white border rounded-2xl border-slate-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                        disabled
                                    >
                                        <option value="">-- сургуулиа эхлээд сонгоно уу --</option>
                                    </select>
                                    @error('department_id')
                                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block mb-2 text-sm font-semibold text-slate-700">Боловсролын зэрэг</label>
                                    <select
                                        name="degree_types_id"
                                        class="w-full px-4 py-3 text-sm text-black transition bg-white border rounded-2xl border-slate-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                    >
                                        @foreach($degreeTypes as $d)
                                            <option value="{{ $d->id }}" @selected(old('degree_types_id') == $d->id)>
                                                {{ $d->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('degree_types_id')
                                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block mb-2 text-sm font-semibold text-slate-700">Хөтөлбөрийн нэр</label>
                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ old('name') }}"
                                        placeholder="Жишээ: Компьютерын ухаан"
                                        class="w-full px-4 py-3 text-sm text-black transition bg-white border rounded-2xl border-slate-200 placeholder-slate-400 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                    >
                                    @error('name')
                                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block mb-2 text-sm font-semibold text-slate-700">Тайлбар</label>
                                    <textarea
                                        name="description"
                                        rows="5"
                                        placeholder="Хөтөлбөрийн товч тайлбар..."
                                        class="w-full px-4 py-3 text-sm text-black transition bg-white border rounded-2xl border-slate-200 placeholder-slate-400 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                    >{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center sm:justify-end">
                                <a href="{{ route('admin.programs.index') }}"
                                   class="inline-flex items-center justify-center px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50">
                                    Болих
                                </a>

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600"
                                >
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
    const schoolSelect = document.getElementById('school_id');
    const deptSelect = document.getElementById('department_id');
    const oldDepartmentId = @json(old('department_id'));
    const urlTpl = @json(route('api.schools.departments', ['school' => '__ID__']));

    function setDeptDisabled(message) {
        deptSelect.innerHTML = `<option value="">${message}</option>`;
        deptSelect.disabled = true;
    }

    async function loadDepartments(schoolId) {
        if (!schoolId) {
            setDeptDisabled('-- сургуулиа түрүүлж сонгоно уу --');
            return;
        }

        setDeptDisabled('Уншиж байна...');

        try {
            const url = urlTpl.replace('__ID__', schoolId);

            const res = await fetch(url, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
            });

            if (!res.ok) throw new Error('Failed');

            const departments = await res.json();

            deptSelect.disabled = false;
            deptSelect.innerHTML =
                `<option value="">-- тэнхим сонгох --</option>` +
                departments.map(d => `<option value="${d.id}">${d.name}</option>`).join('');

            if (oldDepartmentId) {
                deptSelect.value = String(oldDepartmentId);
            }
        } catch (e) {
            console.error(e);
            setDeptDisabled('Тэнхим ачаалж чадсангүй');
        }
    }

    schoolSelect.addEventListener('change', () => loadDepartments(schoolSelect.value));
    loadDepartments(schoolSelect.value);
});
</script>
</x-app-layout>