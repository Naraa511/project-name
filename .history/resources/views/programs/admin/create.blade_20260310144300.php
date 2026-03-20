<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Цэс засах</h2>
                <p class="text-sm text-slate-500">Тэнхимийн веб хуудсанд харагдах цэсний мэдээллийг шинэчилнэ.</p>
            </div>

            <a href="{{ route('department-menus.index') }}"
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
                    <div class="p-6 shadow-sm bg-gradient-to-br from-amber-500 to-orange-500 rounded-3xl">
                        <h3 class="text-xl font-semibold text-white">Цэс засварлах</h3>
                        <p class="mt-3 text-sm leading-6 text-white/90">
                            Та цэсний нэр, тэнхим, эцэг цэс, холбоос болон идэвхтэй төлөвийг шинэчилж болно.
                        </p>

                        <div class="pt-5 mt-5 space-y-3 text-sm border-t border-white/20 text-white/90">
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">1</span>
                                <span>Цэсний нэрийг зөв оруулна</span>
                            </div>
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">2</span>
                                <span>Тэнхимээ зөв сонгоно</span>
                            </div>
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">3</span>
                                <span>Хэрэв дэд цэс бол эцэг цэсээ сонгоно</span>
                            </div>
                            <div class="flex gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">4</span>
                                <span>Хадгалахад өөрчлөлт public хуудсанд нөлөөлнө</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Form panel --}}
                <div class="lg:col-span-2">
                    <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                        <div class="px-6 py-5 border-b bg-slate-50 border-slate-100 sm:px-8">
                            <h3 class="text-lg font-semibold text-slate-800">Цэсний мэдээлэл</h3>
                            <p class="mt-1 text-sm text-slate-500">Доорх талбаруудыг засварлаад хадгална уу.</p>
                        </div>

                        <form method="POST" action="{{ route('department-menus.update', $departmentMenu) }}" class="px-6 py-6 space-y-6 sm:px-8">
                            @csrf
                            @method('PUT')

                            <div class="grid gap-6 md:grid-cols-2">
                                <div class="md:col-span-2">
                                    <label class="block mb-2 text-sm font-semibold text-slate-700">Цэсний нэр</label>
                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ old('name', $departmentMenu->name) }}"
                                        placeholder="Жишээ: Танилцуулга"
                                        class="w-full px-4 py-3 text-sm transition bg-white border text-slate-900 placeholder-slate-400 rounded-2xl border-slate-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                    >
                                    @error('name')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                @if(auth()->user()->role?->name === 'admin')
                                    <div>
                                        <label class="block mb-2 text-sm font-semibold text-slate-700">Тэнхим</label>
                                        <select
                                            id="department_id"
                                            name="department_id"
                                            class="w-full px-4 py-3 text-sm transition bg-white border rounded-2xl border-slate-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                        >
                                            <option value="">-- тэнхим сонгох --</option>
                                            @foreach($departments as $department)
                                                <option value="{{ $department->id }}"
                                                    @selected(old('department_id', $departmentMenu->department_id) == $department->id)>
                                                    {{ $department->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('department_id')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @else
                                    <input type="hidden" name="department_id" value="{{ auth()->user()->department_id }}">
                                @endif

                                <div class="{{ auth()->user()->role?->name === 'admin' ? '' : 'md:col-span-2' }}">
                                    <label class="block mb-2 text-sm font-semibold text-slate-700">Эцэг цэс</label>
                                    <select
                                        id="parent_id"
                                        name="parent_id"
                                        class="w-full px-4 py-3 text-sm transition bg-white border rounded-2xl border-slate-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                    >
                                        <option value="">-- үндсэн цэс --</option>
                                        @foreach($parents as $parent)
                                            <option value="{{ $parent->id }}"
                                                @selected(old('parent_id', $departmentMenu->parent_id) == $parent->id)>
                                                {{ $parent->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="mt-2 text-xs text-slate-500">
                                        Хоосон орхивол үндсэн цэс хэвээр байна.
                                    </p>
                                    @error('parent_id')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block mb-2 text-sm font-semibold text-slate-700">Холбоос</label>
                                    <input
                                        type="text"
                                        name="url"
                                        value="{{ old('url', $departmentMenu->url) }}"
                                        placeholder="/departments/4/about эсвэл #"
                                        class="w-full px-4 py-3 text-sm transition bg-white border text-slate-900 placeholder-slate-400 rounded-2xl border-slate-200 focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                    >
                                    <p class="mt-2 text-xs text-slate-500">
                                        Жишээ нь: /departments/4/about эсвэл https://example.com
                                    </p>
                                    @error('url')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-4 px-4 py-4 border rounded-2xl border-slate-200 bg-slate-50">
                                <div>
                                    <label for="is_active" class="text-sm font-semibold text-slate-700">Идэвхтэй төлөв</label>
                                    <p class="mt-1 text-xs text-slate-500">Идэвхтэй бол public хуудсанд харагдана.</p>
                                </div>

                                <label for="is_active" class="relative inline-flex items-center cursor-pointer">
                                    <input
                                        type="checkbox"
                                        name="is_active"
                                        value="1"
                                        id="is_active"
                                        class="sr-only peer"
                                        @checked(old('is_active', $departmentMenu->is_active))
                                    >
                                    <div class="w-12 h-7 transition rounded-full bg-slate-300 peer-checked:bg-sky-500 after:content-[''] after:absolute after:top-1 after:left-1 after:w-5 after:h-5 after:bg-white after:rounded-full after:transition-all peer-checked:after:translate-x-5"></div>
                                </label>
                            </div>

                            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center sm:justify-end">
                                <a href="{{ route('department-menus.index') }}"
                                   class="inline-flex items-center justify-center px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50">
                                    Болих
                                </a>

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600"
                                >
                                    Өөрчлөлт хадгалах
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>