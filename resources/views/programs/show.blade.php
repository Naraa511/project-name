@extends('DepartmentPage.layout')

@section('content')
    @include('DepartmentPage.partials.menu', [
        'menus' => $menus,
        'department' => $department
    ])
<!-- http://localhost:8000/programs/9 энэ дээр хөтөлбөрүүдийг харуулах-->
    <section class="py-10 bg-slate-50">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-12">

                {{-- LEFT SIDEBAR --}}
                <aside class="lg:col-span-3">
                    <div class="p-6 bg-white border shadow-sm rounded-3xl border-slate-200">
                        <h3 class="mb-5 text-xl font-bold text-slate-800">
                            Хөтөлбөр
                        </h3>

                        <div class="space-y-2">
                            @foreach($otherPrograms as $item)
                                <a href="{{ route('programs.show', $item->id) }}"
                                   class="block rounded-xl px-4 py-3 text-sm transition
                                   {{ $program->id === $item->id
                                        ? 'bg-sky-100 text-sky-700 font-semibold'
                                        : 'text-slate-700 hover:bg-slate-100' }}">
                                    {{ $item->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </aside>

                {{-- RIGHT CONTENT --}}
                <div class="lg:col-span-9">
                    <div class="p-8 bg-white border shadow-sm rounded-3xl border-slate-200">
                        <h1 class="text-3xl font-bold text-slate-800">
                            {{ $program->name }}
                        </h1>

                        @if($program->degreeType)
                            <p class="mt-3 text-sm font-medium text-emerald-600">
                                {{ $program->degreeType->name }}
                            </p>
                        @endif

                        <div class="mt-6 leading-8 prose max-w-none text-slate-700">
                            {!! $program->description ?: '<p>Тайлбар байхгүй.</p>' !!}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection