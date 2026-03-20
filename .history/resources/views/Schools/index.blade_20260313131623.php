<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Сургууль</h2>
                <p class="mt-1 text-sm text-slate-500">Сургуулиудыг харах, засах болон удирдах хэсэг.</p>
            </div>

            <a href="{{ route('admin.schools.create') }}"
               class="inline-flex items-center justify-center px-5 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600">
                Сургууль нэмэх
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 dark:bg-gray-900" x-data="{ open:false, deleteUrl:'', schoolName:'' }">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

                {{-- SIDEBAR --}}
                <x-admin-sidebar />

                {{-- MAIN CONTENT --}}
                <main class="lg:col-span-12">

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

                    <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                        <div class="p-5 sm:p-6">
                            @if($schools->count())
                                <div class="overflow-hidden border rounded-3xl border-slate-200">
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full">
                                            <thead class="bg-slate-50">
                                                <tr class="border-b border-slate-200">
                                                    <th class="px-6 py-4 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">
                                                        Нэр
                                                    </th>
                                                    <th class="px-6 py-4 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">
                                                        Үйлдэл
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody class="divide-y divide-slate-100">
                                                @foreach($schools as $school)
                                                    <tr class="transition hover:bg-slate-50/80">
                                                        <td class="px-6 py-4">
                                                            <div class="font-semibold text-slate-800">
                                                                {{ $school->name }}
                                                            </div>
                                                        </td>

                                                        <td class="px-6 py-4">
                                                            <div class="flex items-center gap-2">
                                                                <a href="{{ route('admin.schools.edit', $school) }}"
                                                                   class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-white">
                                                                    Засах
                                                                </a>

                                                                <button type="button"
                                                                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white transition rounded-2xl bg-rose-500 hover:bg-rose-600"
                                                                        @click="
                                                                            open = true;
                                                                            deleteUrl = '{{ route('admin.schools.destroy', $school) }}';
                                                                            schoolName = '{{ addslashes($school->name) }}';
                                                                        ">
                                                                    Устгах
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="mt-6">
                                    {{ $schools->links() }}
                                </div>
                            @else
                                <div class="p-8 text-center border rounded-3xl border-slate-200 bg-slate-50">
                                    <p class="text-sm font-medium text-slate-600">Сургууль олдсонгүй.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                </main>
            </div>
        </div>

        {{-- Modal --}}
        <div x-show="open"
             x-transition.opacity
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             style="display: none;">

            <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="open = false"></div>

            <div x-transition
                 class="relative z-10 w-full max-w-md p-6 bg-white border shadow-2xl rounded-3xl border-slate-200">
                <div class="flex items-center justify-center w-12 h-12 mx-auto rounded-full bg-rose-100">
                    <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v4m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.67 18h16.66a1 1 0 00.88-1.5l-7.5-13a1 1 0 00-1.76 0z"/>
                    </svg>
                </div>

                <div class="mt-4 text-center">
                    <h3 class="text-lg font-bold text-slate-900">Сургууль устгах уу?</h3>

                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        <span class="font-semibold text-slate-800" x-text="schoolName"></span>
                        сургуулийг устгахдаа итгэлтэй байна уу?
                    </p>

                    <p class="mt-2 text-sm font-medium text-rose-600">
                        Энэ үйлдлийг буцаах боломжгүй.
                    </p>
                </div>

                <div class="flex flex-col-reverse gap-3 mt-6 sm:flex-row sm:justify-end">
                    <button type="button"
                            class="inline-flex items-center justify-center px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50"
                            @click="open = false">
                        Болих
                    </button>

                    <form :action="deleteUrl" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center justify-center px-5 py-3 text-sm font-semibold text-white transition rounded-2xl bg-rose-500 hover:bg-rose-600">
                            Тийм, устга
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>