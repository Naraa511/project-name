<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold">Хэрэглэгчид</h2>

            <a class="inline-flex items-center justify-center px-4 py-2 text-white bg-indigo-600 rounded"
               href="{{ route('admin.users.create') }}">
                Хэрэглэгч нэмэх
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

            <div class="overflow-hidden bg-white rounded-lg shadow-sm dark:bg-gray-800">
                <div class="p-4 sm:p-6">

                    {{-- Filters --}}
                    <form method="GET" action="{{ route('admin.users.index') }}"
                          class="flex flex-col gap-3 mb-5 lg:flex-row lg:items-end lg:justify-between">

                        <div class="grid w-full grid-cols-1 gap-3 sm:grid-cols-3">
                            <div class="sm:col-span-1">
                                <label class="block mb-1 text-sm text-gray-600 dark:text-gray-300">Хайх</label>
                                <input
                                    name="q"
                                    value="{{ $q ?? request('q') }}"
                                    placeholder="Нэр эсвэл имэйл..."
                                    class="w-full px-3 py-2 text-black border rounded"
                                />
                            </div>

                            <div class="sm:col-span-1">
                                <label class="block mb-1 text-sm text-gray-600 dark:text-gray-300">Хэрэглэгчийн түвшин</label>
                                <select name="role" class="w-full px-3 py-2 text-black border rounded">
                                    <option value="">Хэрэглэгчийн түвшин</option>
                                    @foreach($roles as $r)
                                        <option value="{{ $r->id }}" @selected((string)($role ?? request('role')) === (string)$r->id)>
                                            {{ $r->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="sm:col-span-1">
                                <label class="block mb-1 text-sm text-gray-600 dark:text-gray-300">Статус</label>
                                <select name="status" class="w-full px-3 py-2 text-black border rounded">
                                    <option value="">Бүх статус</option>
                                    @foreach(['active','inactive','suspended'] as $s)
                                        <option value="{{ $s }}" @selected(($status ?? request('status')) === $s)>
                                            {{ $s }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <button class="px-4 py-2 text-white bg-indigo-600 rounded">Хайх</button>

                            <a class="px-4 py-2 bg-gray-200 rounded"
                               href="{{ route('admin.users.index') }}">
                                Арилгах
                            </a>
                        </div>
                    </form>

                    @php
                        $roleBadge = function ($roleName) {
                            return match ($roleName) {
                                'admin' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-200',
                                'teacher' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-200',
                                default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200',
                            };
                        };

                        $statusBadge = function ($status) {
                            return match ($status) {
                                'active' => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-200',
                                'inactive' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200',
                                'suspended' => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-200',
                                default => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200',
                            };
                        };
                    @endphp

                    {{-- Mobile: cards --}}
                    <div class="space-y-3 md:hidden">
                        @forelse($users as $u)
                            <div class="p-4 border border-gray-200 rounded-lg dark:border-gray-700">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <div class="text-base font-semibold text-gray-900 dark:text-gray-100">
                                            {{ $u->name }}
                                        </div>
                                        <div class="text-sm text-gray-600 dark:text-gray-300">
                                            {{ $u->email }}
                                        </div>
                                    </div>

                                    <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-medium {{ $roleBadge($u->role?->name) }}">
                                        {{ $u->role?->name ?? '—' }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 gap-2 mt-3 text-sm text-gray-700 dark:text-gray-200">
                                    <div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Сургууль</div>
                                        <div class="font-medium">{{ $u->school?->name ?? '—' }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Тэнхим</div>
                                        <div class="font-medium">{{ $u->department?->name ?? '—' }}</div>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Status</div>
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $statusBadge($u->status) }}">
                                            {{ $u->status ?? '—' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-2 mt-4 sm:flex-row">
                                    <a class="inline-flex items-center justify-center px-3 py-2 text-sm bg-gray-200 rounded dark:bg-gray-700 dark:text-gray-100"
                                       href="{{ route('admin.users.edit', $u) }}">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}">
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
                                Хэрэглэгч олдсонгүй.
                            </div>
                        @endforelse
                    </div>

                    {{-- Desktop/tablet: table --}}
                    <div class="hidden md:block">
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead class="text-sm text-left text-gray-600 dark:text-gray-300">
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <th class="py-3 pr-4">Нэр</th>
                                    <th class="py-3 pr-4">Мэйл</th>
                                    <th class="py-3 pr-4">Сургууль</th>
                                    <th class="py-3 pr-4">Тэнхим</th>
                                    <th class="py-3 pr-4">Хэрэглэгчийн түвшин</th>
                                    <th class="py-3 pr-4">Статус</th>
                                    <th class="w-56 py-3">Үйлдлүүд</th>
                                </tr>
                                </thead>

                                <tbody class="text-sm text-gray-800 dark:text-gray-100">
                                @forelse($users as $u)
                                    <tr class="border-b border-gray-100 dark:border-gray-700">
                                        <td class="py-3 pr-4 font-medium">{{ $u->name }}</td>
                                        <td class="py-3 pr-4">{{ $u->email }}</td>
                                        <td class="py-3 pr-4">{{ $u->school?->name ?? '—' }}</td>
                                        <td class="py-3 pr-4">{{ $u->department?->name ?? '—' }}</td>

                                        <td class="py-3 pr-4">
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $roleBadge($u->role?->name) }}">
                                                {{ $u->role?->name ?? '—' }}
                                            </span>
                                        </td>

                                        <td class="py-3 pr-4">
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $statusBadge($u->status) }}">
                                                {{ $u->status ?? '—' }}
                                            </span>
                                        </td>

                                        <td class="py-3">
                                            <div class="flex gap-2">
                                                <a class="px-3 py-1 bg-gray-200 rounded dark:bg-gray-700 dark:text-gray-100"
                                                   href="{{ route('admin.users.edit', $u) }}">
                                                    Засах
                                                </a>

                                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="px-3 py-1 text-white bg-red-600 rounded"
                                                            onclick="return confirm('Delete?')">
                                                        Устгах
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-6 text-center text-gray-500 dark:text-gray-300">
                                           Хэрэглэгч олдсонгүй.
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>