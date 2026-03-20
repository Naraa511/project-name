<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Тэнхим засах</h2>
            </div>

            <a href="{{ route('admin.departments.index') }}"
               class="inline-flex items-center justify-center px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50">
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
                        <h3 class="text-xl font-semibold text-white">Тэнхимийн мэдээлэл шинэчлэх</h3>
                        <p class="mt-3 text-sm leading-6 text-white/90">
                            Тэнхимийн харьяалагдах сургууль болон нэрийг засварлаж шинэчилнэ.
                        </p>

                        <div class="pt-5 mt-5 space-y-3 text-sm border-t border-white/20 text-white/90">
                            @foreach ([
                                'Харьяалагдах сургуулийг шалгана',
                                'Тэнхимийн нэрийг шинэчилнэ',
                                'Шинэчлэх товч дарж хадгална',
                            ] as $index => $step)
                                <div class="flex gap-3">
                                    <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-white/20">
                                        {{ $index + 1 }}
                                    </span>
                                    <span>{{ $step }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Right form panel --}}
                <div class="lg:col-span-2">
                    <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                        <div class="px-6 py-5 border-b bg-slate-50 border-slate-100 sm:px-8">
                            <h3 class="text-lg font-semibold text-slate-800">Тэнхимийн мэдээлэл</h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Доорх талбаруудыг засварлаад хадгална уу.
                            </p>
                        </div>

                        <form method="POST"
                              action="{{ route('admin.departments.update', $department) }}"
                              class="px-6 py-6 space-y-6 sm:px-8">
                            @csrf
                            @method('PUT')

                            <x-form.field
                                name="school_id"
                                label="Сургууль"
                                :required="true"
                                :error="$errors->first('school_id')"
                            >
                                <select
                                    name="school_id"
                                    id="school_id"
                                    class="w-full px-4 py-3 text-sm bg-white border text-slate-900 border-slate-200 rounded-2xl focus:border-sky-500 focus:ring-4 focus:ring-sky-100"
                                >
                                    <option value="">-- Сургууль сонго --</option>
                                    @foreach($schools as $school)
                                        <option value="{{ $school->id }}" @selected(old('school_id', $department->school_id) == $school->id)>
                                            {{ $school->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </x-form.field>

                            <x-form.field
                                name="name"
                                label="Тэнхимийн нэр"
                                :required="true"
                                :error="$errors->first('name')"
                            >
                                <x-form.input
                                    name="name"
                                    type="text"
                                    value="{{ old('name', $department->name) }}"
                                    placeholder="Жишээ: Компьютерын ухааны тэнхим"
                                />
                            </x-form.field>

                            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center sm:justify-end">
                                <a href="{{ route('admin.departments.index') }}"
                                   class="inline-flex items-center justify-center px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50">
                                    Болих
                                </a>

                                <button type="submit"
                                        class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-amber-500 hover:bg-amber-600">
                                    Шинэчлэх
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>