<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Хөтөлбөрүүд</h2>
                <p class="mt-1 text-sm text-slate-500">Өөрийн тэнхимийн хөтөлбөрүүдийг харах, засах, устгах хэсэг.</p>
            </div>

            <a href="{{ route('teacher.programs.create') }}"
               class="inline-flex items-center justify-center px-5 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600">
                Хөтөлбөр нэмэх
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 dark:bg-gray-900" x-data="{ open:false, deleteUrl:'', userName:'' }">
        <div class="px-2 mx-auto max-w-7xl sm:px-6 lg:px-2">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                 <x-teacher-sidebar />

                <main class="lg:col-span-9">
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
                            <div class="p-5 sm:p-6">

                                {{-- Mobile --}}
                                <div class="space-y-4 lg:hidden">
                                    @forelse($programs as $p)
                                        <div class="p-5 transition border shadow-sm rounded-3xl border-slate-200 bg-slate-50/50 hover:shadow-md">
                                            <div class="flex items-start justify-between gap-3">
                                                <div class="min-w-0">
                                                    <h3 class="text-base font-semibold truncate text-slate-900">{{ $p->name }}</h3>
                                                </div>

                                                <span class="shrink-0 inline-flex min-w-[96px] justify-center rounded-full px-3 py-1 text-xs font-semibold text-center {{ $degreeBadge($p->degreeType?->name) }}">
                                                    {{ $p->degreeType?->name ?? '—' }}
                                                </span>
                                            </div>

                                            <div class="flex flex-col gap-2 mt-5 sm:flex-row">
                                                @can('update', $p)
                                                    <a href="{{ route('teacher.programs.edit', $p) }}"
                                                    class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-white">
                                                        Засах
                                                    </a>
                                                @endcan

                                                <form method="POST" action="{{ route('teacher.programs.destroy', $p) }}" class="w-full sm:w-auto">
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
                                            <table class="min-w-full">
                                                <thead class="bg-slate-50">
                                                    <tr class="border-b border-slate-200">
                                                        <th class="px-4 py-3 text-sm font-semibold tracking-wider text-left uppercase text-slate-500">Зураг</th>
                                                        <th class="px-6 py-4 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">
                                                            Хөтөлбөрийн нэр
                                                        </th>
                                                        <th class="px-6 py-4 text-xs font-semibold tracking-wider text-center uppercase text-slate-500">
                                                            Боловсролын зэрэг
                                                        </th>
                                                        <th class="px-6 py-4 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">
                                                            Үйлдэл
                                                        </th>
                                                    </tr>
                                                </thead>

                                                <tbody class="divide-y divide-slate-100">
                                                    @forelse($programs as $p)
                                                        <tr class="transition hover:bg-slate-50/80">
                                                            <td class="px-4 py-3">
                                                                @if($program->image)
                                                                    <img
                                                                        src="{{ asset('storage/' . $program->image) }}"
                                                                        class="object-cover w-16 h-12 border rounded-lg"
                                                                    >
                                                                @else
                                                                    <div class="flex items-center justify-center w-16 h-12 text-xs rounded-lg text-slate-400 bg-slate-100">
                                                                        No Image
                                                                    </div>
                                                                @endif
                                                            </td> 
                                                            <td class="px-6 py-4">
                                                                <div class="font-semibold text-slate-800">{{ $p->name }}</div>
                                                            </td>

                                                            <td class="px-6 py-4 text-center">
                                                                <span class="inline-flex min-w-[110px] justify-center rounded-full px-3 py-1 text-xs font-semibold text-center {{ $degreeBadge($p->degreeType?->name) }}">
                                                                    {{ $p->degreeType?->name ?? '—' }}
                                                                </span>
                                                            </td>

                                                            <td class="px-6 py-4">
                                                                <div class="flex items-center gap-2">
                                                                    @can('update', $p)
                                                                        <a href="{{ route('teacher.programs.edit', $p) }}"
                                                                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-white">
                                                                            Засах
                                                                        </a>
                                                                    @endcan

                                                                    <form method="POST" action="{{ route('teacher.programs.destroy', $p) }}">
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
                                                            <td colspan="3" class="px-6 py-10 text-center text-slate-500">
                                                                Хөтөлбөр олдсонгүй.
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>