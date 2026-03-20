<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">
                    Тэнхимийн эрхлэгчийн админ самбар
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Профайл, хөтөлбөр болон тэнхимийн цэсний удирдлагын хэсэг.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

                {{-- Sidebar --}}
                <x-teacher-sidebar />

                {{-- Main content --}}
                <main class="lg:col-span-9">
                    <div class="grid gap-6">

                        <div class="overflow-hidden shadow-sm rounded-3xl bg-gradient-to-br from-sky-500 to-cyan-500">
                            <div class="p-8">
                                <p class="text-sm font-medium text-white/80">Тавтай морил</p>
                                <h3 class="mt-2 text-2xl font-bold text-white">
                                    {{ auth()->user()->username ?? auth()->user()->name }}
                                </h3>
                                <p class="mt-3 text-sm leading-6 text-white/90">
                                    Энэ хэсгээс та өөрийн тэнхимийн хөтөлбөрүүд болон цэсийн мэдээллийг удирдах боломжтой.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <a href="{{ route('profile.edit') }}"
                               class="block p-5 transition bg-white border shadow-sm rounded-3xl border-slate-200 hover:shadow-md hover:bg-slate-50">
                                <h4 class="text-base font-semibold text-slate-800">Профайл</h4>
                                <p class="mt-2 text-sm text-slate-500">
                                    Хувийн мэдээллээ харах, шинэчлэх.
                                </p>
                            </a>

                            <a href="{{ route('teacher.programs.index') }}"
                               class="block p-5 transition bg-white border shadow-sm rounded-3xl border-slate-200 hover:shadow-md hover:bg-slate-50">
                                <h4 class="text-base font-semibold text-slate-800">Хөтөлбөрүүд</h4>
                                <p class="mt-2 text-sm text-slate-500">
                                    Тэнхимийн хөтөлбөрүүдийг удирдах.
                                </p>
                            </a>

                            <a href="{{ route('department-menus.index') }}"
                               class="block p-5 transition bg-white border shadow-sm rounded-3xl border-slate-200 hover:shadow-md hover:bg-slate-50">
                                <h4 class="text-base font-semibold text-slate-800">Тэнхимийн цэс</h4>
                                <p class="mt-2 text-sm text-slate-500">
                                    Веб хуудсанд харагдах цэсүүдийг тохируулах.
                                </p>
                            </a>
                        </div>

                    </div>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>