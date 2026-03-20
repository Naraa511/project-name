<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Хэрэглэгчид</h2>
                <p class="mt-1 text-sm text-slate-500">Системийн хэрэглэгчдийг харах, хайх, засах болон удирдах хэсэг.</p>
            </div>

            <a href="{{ route('admin.users.create') }}"
               class="inline-flex items-center justify-center px-5 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600">
                Хэрэглэгч нэмэх
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 dark:bg-gray-900" x-data="{ open:false, deleteUrl:'', userName:'' }">
        <div class="w-full px-4 mx-auto max-w-screen-2xl sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

                {{-- SIDEBAR --}}
                <x-admin-sidebar />

                {{-- MAIN CONTENT --}}
                <main class="lg:col-span-10">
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
                            $roleBadge = function ($roleName) {
                                return match ($roleName) {
                                    'admin' => 'bg-violet-100 text-violet-700',
                                    'teacher' => 'bg-sky-100 text-sky-700',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                            };

                            $statusBadge = function ($status) {
                                return match ($status) {
                                    'active' => 'bg-emerald-100 text-emerald-700',
                                    'inactive' => 'bg-slate-100 text-slate-700',
                                    'suspended' => 'bg-rose-100 text-rose-700',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                            };

                            $statusLabel = function ($status) {
                                return match ($status) {
                                    'active' => 'Идэвхтэй',
                                    'inactive' => 'Идэвхгүй',
                                    'suspended' => 'Түр хаасан',
                                    default => 'Тодорхойгүй',
                                };
                            };
                        @endphp

                        <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                            <div class="p-5 border-b bg-slate-50 border-slate-100 sm:p-6">
                                <form method="GET"
                                    action="{{ route('admin.users.index') }}"
                                    class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">

                                    <div class="grid w-full grid-cols-1 gap-4 md:grid-cols-3">
                                        <div>
                                            <label class="block mb-2 text-sm font-semibold text-slate-700">Хайх</label>
                                            <input
                                                type="text"
                                                name="q"
                                                value="{{ $q ?? request('q') }}"
                                                placeholder="Нэр эсвэл имэйл..."
                                                class="w-full px-4 py-3 text-sm bg-white border text-slate-900 border-slate-200 rounded-2xl placeholder-slate-400 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                            />
                                        </div>

                                        <div>
                                            <label class="block mb-2 text-sm font-semibold text-slate-700">Хэрэглэгчийн түвшин</label>
                                            <select
                                                name="role"
                                                class="w-full px-4 py-3 text-sm bg-white border border-slate-200 rounded-2xl text-slate-900 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                            >
                                                <option value="">Бүгд</option>
                                                @foreach($roles as $r)
                                                    <option value="{{ $r->id }}" @selected((string)($role ?? request('role')) === (string)$r->id)>
                                                        {{ $r->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block mb-2 text-sm font-semibold text-slate-700">Статус</label>
                                            <select
                                                name="status"
                                                class="w-full px-4 py-3 text-sm bg-white border border-slate-200 rounded-2xl text-slate-900 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                            >
                                                <option value="">Бүх статус</option>
                                                @foreach(['active','inactive','suspended'] as $s)
                                                    <option value="{{ $s }}" @selected(($status ?? request('status')) === $s)>
                                                        {{ $statusLabel($s) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="flex flex-col gap-3 sm:flex-row">
                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center px-5 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600"
                                        >
                                            Хайх
                                        </button>

                                        <a
                                            href="{{ route('admin.users.index') }}"
                                            class="inline-flex items-center justify-center px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50"
                                        >
                                            Арилгах
                                        </a>
                                    </div>
                                </form>
                            </div>

                            <div class="p-5 sm:p-6">
                                {{-- Mobile --}}
                                <div class="space-y-4 lg:hidden">
                                    @forelse($users as $u)
                                        <div class="p-5 transition border shadow-sm rounded-3xl border-slate-200 bg-slate-50/50 hover:shadow-md">
                                            <div class="flex items-start justify-between gap-3">
                                                <div class="min-w-0">
                                                    <h3 class="text-base font-semibold truncate text-slate-900">{{ $u->name }}</h3>
                                                    <p class="mt-1 text-sm break-all text-slate-500">{{ $u->email }}</p>
                                                </div>

                                                <span class="shrink-0 inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $roleBadge($u->role?->name) }}">
                                                    {{ $u->role?->name ?? '—' }}
                                                </span>
                                            </div>

                                            <div class="grid grid-cols-2 gap-4 mt-4 text-sm">
                                                <div>
                                                    <p class="text-xs font-medium tracking-wide uppercase text-slate-400">Сургууль</p>
                                                    <p class="mt-1 font-medium text-slate-700">{{ $u->school?->name ?? '—' }}</p>
                                                </div>

                                                <div>
                                                    <p class="text-xs font-medium tracking-wide uppercase text-slate-400">Тэнхим</p>
                                                    <p class="mt-1 font-medium text-slate-700">{{ $u->department?->name ?? '—' }}</p>
                                                </div>

                                                <div class="col-span-2">
                                                    <p class="text-xs font-medium tracking-wide uppercase text-slate-400">Статус</p>
                                                    <span class="inline-flex mt-1 rounded-full px-3 py-1 text-xs font-semibold {{ $statusBadge($u->status) }}">
                                                        {{ $statusLabel($u->status) }}
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="flex flex-col gap-2 mt-5 sm:flex-row">
                                                <a href="{{ route('admin.users.edit', $u) }}"
                                                class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-white">
                                                    Засах
                                                </a>

                                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="w-full sm:w-auto">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            onclick="return confirm('Энэ хэрэглэгчийг устгах уу?')"
                                                            class="inline-flex items-center justify-center w-full px-4 py-2.5 text-sm font-semibold text-white transition rounded-2xl bg-rose-500 hover:bg-rose-600">
                                                        Устгах
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="p-8 text-center border rounded-3xl border-slate-200 bg-slate-50">
                                            <p class="text-sm font-medium text-slate-600">Хэрэглэгч олдсонгүй.</p>
                                        </div>
                                    @endforelse
                                </div>

                                {{-- Desktop --}}
                                <div class="hidden lg:block">
                                    <div class="overflow-hidden border rounded-3xl border-slate-200">
                                        <div class="overflow-x-auto">
                                            <table class="min-w-full">
                                                <thead class="bg-slate-50">
                                                    <tr class="border-b border-slate-200">
                                                        <th class="px-6 py-4 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Нэр</th>
                                                        <th class="px-6 py-4 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Мэйл</th>
                                                        <th class="px-6 py-4 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Сургууль</th>
                                                        <th class="px-6 py-4 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Тэнхим</th>
                                                        <th class="px-6 py-4 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Түвшин</th>
                                                        <th class="px-6 py-4 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Статус</th>
                                                        <th class="px-6 py-4 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Үйлдэл</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="divide-y divide-slate-100">
                                                    @forelse($users as $u)
                                                        <tr class="transition hover:bg-slate-50/80">
                                                            <td class="px-6 py-4">
                                                                <div class="font-semibold text-slate-800">{{ $u->name }}</div>
                                                            </td>

                                                            <td class="px-6 py-4 text-sm text-slate-600">
                                                                {{ $u->email }}
                                                            </td>

                                                            <td class="px-6 py-4 text-sm text-slate-700">
                                                                {{ $u->school?->name ?? '—' }}
                                                            </td>

                                                            <td class="px-6 py-4 text-sm text-slate-700">
                                                                {{ $u->department?->name ?? '—' }}
                                                            </td>

                                                            <td class="px-6 py-4">
                                                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $roleBadge($u->role?->name) }}">
                                                                    {{ $u->role?->name ?? '—' }}
                                                                </span>
                                                            </td>

                                                            <td class="px-6 py-4">
                                                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusBadge($u->status) }}">
                                                                    {{ $statusLabel($u->status) }}
                                                                </span>
                                                            </td>

                                                            <td class="px-6 py-4">
                                                                <div class="flex items-center gap-2">
                                                                    <a href="{{ route('admin.users.edit', $u) }}"
                                                                    class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-white">
                                                                        Засах
                                                                    </a>

                                                                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit"
                                                                                onclick="return confirm('Энэ хэрэглэгчийг устгах уу?')"
                                                                                class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white transition rounded-2xl bg-rose-500 hover:bg-rose-600">
                                                                            Устгах
                                                                        </button>
                                                                    </form>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                                                                Хэрэглэгч олдсонгүй.
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-6">
                                    {{ $users->links() }}
                                </div>
                            </div>
                        </div>
                </main>
            </div>        
        </div>
    </div>
</x-app-layout>