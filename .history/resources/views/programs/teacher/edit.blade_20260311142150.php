<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Хөтөлбөр засах</h2>
            </div>

            <a href="{{ route('teacher.programs.index') }}"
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
                    <div class="p-6 shadow-sm bg-gradient-to-br from-indigo-500 to-sky-500 rounded-3xl">
                        <h3 class="text-xl font-semibold text-white">Шинэ хөтөлбөр үүсгэх</h3>
                        <p class="mt-3 text-sm leading-6 text-white/90">
                            Боловсролын зэрэг, хөтөлбөрийн нэр болон тайлбарыг зөв оруулснаар мэдээлэл зөв хадгалагдана.
                        </p>

                        <div class="pt-5 mt-5 space-y-3 text-sm border-t border-white/20 text-white/90">
                            @foreach ([
                                'Эхлээд боловсролын зэргээ сонгоно',
                                'Хөтөлбөрийн нэр, тайлбараа бөглөнө',
                                'Хадгалах товч дарж бүртгэнэ',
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
                            <h3 class="text-lg font-semibold text-slate-800">Хөтөлбөрийн мэдээлэл</h3>
                            <p class="mt-1 text-sm text-slate-500">
                                Доорх талбаруудыг бөглөөд хадгална уу.
                            </p>
                        </div>
                        <form method="POST" action="{{ route('teacher.programs.update', $program) }}" class="space-y-4">
                            @csrf
                            @method('PUT')

                            <x-form.field
                                name="degree_type_id"
                                label="Боловсролын зэрэг"
                                :required="true"
                                :error="$errors->first('degree_type_id')"
                                class="md:col-span-2"
                            >
                                <x-form.select name="degree_type_id">
                                    <option value="">-- сонгох --</option>
                                    @foreach($degreeTypes as $d)
                                        <option value="{{ $d->id }}" @selected(old('degree_types_id', $program->degree_types_id) == $d->id)>
                                            {{ $d->name }}
                                        </option>
                                    @endforeach
                                </x-form.select>
                                 @error('degree_types_id') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                            </x-form.field>
                            <x-form.field
                                name="name"
                                label="Хөтөлбөрийн нэр"
                                :required="true"
                                :error="$errors->first('name')"
                                class="md:col-span-2"
                            >
                                <x-form.input
                                    name="name"
                                    type="text"
                                    value="{{ old('name', $program->name) }}"
                                  
                                />
                                @error('name') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                            </x-form.field>
                            <x-form.field
                                name="description"
                                label="Тайлбар"
                                :error="$errors->first('description')"
                                hint="Хөтөлбөрийн товч тайлбар оруулна."
                                class="md:col-span-2"
                            >
                                <x-form.textarea
                                    name="description"
                                    rows="8"
                                    placeholder="Хөтөлбөрийн товч тайлбар..."
                                >{{ old('description', $program->description) }}</x-form.textarea>
                                 @error('description') <div class="mt-1 text-sm text-red-500">{{ $message }}</div> @enderror
                            </div>
                            </x-form.field>
                            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center sm:justify-end">
                                <a href="{{ route('teacher.programs.index') }}"
                                   class="inline-flex items-center justify-center px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50">
                                    Болих
                                </a>

                                <button type="submit"
                                        class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white transition shadow-sm rounded-2xl bg-sky-500 hover:bg-sky-600">
                                    Шинэчлэх
                                </button>
                            </div>                           
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    @endpush

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

        <script>
            $(function () {
                $('#description').summernote({
                    height: 300,
                    placeholder: 'Хөтөлбөрийн товч тайлбар бичнэ үү...',
                   
                    toolbar: [
                        ['fontname', ['fontname']],
                        ['style', ['style']],
                        ['font', ['bold', 'underline', 'italic', 'clear']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link', 'picture', 'table']],
                        ['view', ['codeview']],
                        
                    ]
                });
            });
        </script>
    @endpush
</x-app-layout>