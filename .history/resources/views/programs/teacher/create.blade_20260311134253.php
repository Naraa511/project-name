<x-app-layout>
    @php
        $fieldClass = 'w-full px-4 py-3 text-sm text-slate-900 transition bg-white border rounded-2xl placeholder-slate-400 focus:ring-4';
        $normalFieldClass = $fieldClass . ' border-slate-200 focus:border-sky-500 focus:ring-sky-100';
        $errorFieldClass = $fieldClass . ' border-red-300 focus:border-red-500 focus:ring-red-100';
        $labelClass = 'block mb-2 text-sm font-semibold text-slate-700';
        $errorClass = 'mt-2 text-sm text-red-600';
        $buttonSecondaryClass = 'inline-flex items-center justify-center px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50';
        $buttonPrimaryClass = 'inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600';
    @endphp
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Хөтөлбөр нэмэх</h2>
            </div>

            <a href="{{ route('teacher.programs.index') }}" class="{{ $buttonSecondaryClass }}">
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
                            @foreach ([
                                'Эхлээд боловсролын зэргээ сонгоно',
                                'Хөтөлбөрийн нэр, тайлбараа бөглөөд хадгална',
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
                <div class="lg:col-span-2">
                    <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                        <div class="px-6 py-5 border-b bg-slate-50 border-slate-100 sm:px-8">
                            <h3 class="text-lg font-semibold text-slate-800">Хөтөлбөрийн мэдээлэл</h3>
                            <p class="mt-1 text-sm text-slate-500">Доорх талбаруудыг бөглөөд хадгална уу.</p>
                        </div>
                        <form method="POST" action="{{ route('teacher.programs.store') }}" class="space-y-4">
                            @csrf

                            <div>
                                <label class="block mb-1 text-sm">Боловсролын зэрэг</label>
                                <select name="degree_types_id" class="w-full px-3 py-2 text-black border rounded">
                                    @foreach($degreeTypes as $d)
                                        <option value="{{ $d->id }}" @selected(old('degree_types_id') == $d->id)>{{ $d->name }}</option>
                                    @endforeach
                                </select>
                                @error('degree_types_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                            </div>

                            <div>
                                <label class="block mb-1 text-sm">Хөтөлбөрийн нэр</label>
                                <input name="name" value="{{ old('name') }}" class="w-full px-3 py-2 text-black border rounded">
                                @error('name') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                            </div>

                            <div>
                                <label class="block mb-1 text-sm">Тайлбар</label>
                                <textarea name="description" class="w-full px-3 py-2 text-black border rounded" rows="4">{{ old('description') }}</textarea>
                                @error('description') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                            </div>

                            <div class="flex gap-2">
                                <button class="px-4 py-2 text-white bg-indigo-600 rounded">Хадгалах</button>
                                <a class="px-4 py-2 bg-gray-200 rounded" href="{{ route('teacher.programs.index') }}">Буцах</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>