@extends('DepartmentPage.layout')

@section('content')
    @include('DepartmentPage.partials.menu', [
        'menus' => $menus,
        'department' => $department
    ])
    <section class="py-12 bg-slate-50">
        <div class="max-w-5xl px-4 mx-auto sm:px-6 lg:px-8">

            <a href="{{ url()->previous() }}"
            class="inline-flex items-center mb-6 text-sm font-medium text-emerald-600 hover:underline">
                ← Буцах
            </a>

            <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                @if($program->image)
                    <img
                        src="{{ asset('storage/' . $program->image) }}"
                        alt="{{ $program->name }}"
                        class="object-cover w-full h-80"
                    >
                @endif

                <div class="p-8">
                    <p class="text-sm font-semibold tracking-widest uppercase text-emerald-600">
                        Хөтөлбөр
                    </p>

                    <h1 class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $program->name }}
                    </h1>

                    @if($program->degreeType)
                        <p class="mt-3 text-base font-medium text-slate-500">
                            Зэрэг: {{ $program->degreeType->name }}
                        </p>
                    @endif

                    @if($program->department)
                        <p class="mt-1 text-sm text-slate-500">
                            Тэнхим: {{ $program->department->name }}
                        </p>
                    @endif

                    @if($program->department?->school)
                        <p class="mt-1 text-sm text-slate-500">
                            Сургууль: {{ $program->department->school->name }}
                        </p>
                    @endif

                    <div class="mt-6 leading-8 text-slate-700">
                        {!! $program->description ?: 'Тайлбар байхгүй.' !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection