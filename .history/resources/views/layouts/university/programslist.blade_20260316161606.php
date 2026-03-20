@extends('layouts.university.index')

@section('content')
<section class="min-h-screen py-12 bg-gradient-to-b from-slate-50 via-white to-slate-100">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-10 text-center">
            <p class="text-sm font-semibold tracking-[0.25em] uppercase text-emerald-600">
                Хөтөлбөрүүд
            </p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-800 sm:text-4xl">
                Бакалаврын хөтөлбөрүүд
            </h1>
            <p class="max-w-2xl mx-auto mt-4 text-sm leading-7 text-slate-500 sm:text-base">
                Манай сургуулийн бакалаврын түвшний хөтөлбөрүүдтэй танилцаж,
                өөрт тохирох мэргэжлийн чиглэлээ сонгоно уу.
            </p>
        </div>

        @if($programs->count())
            <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($programs as $program)
                    <div class="overflow-hidden transition-all duration-300 bg-white border shadow-sm group rounded-3xl border-slate-200 hover:-translate-y-1 hover:shadow-xl">
                        <div class="p-6">
                            <div class="flex items-center justify-between gap-3 mb-4">
                                <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-700">
                                    Бакалавр
                                </span>

                                @if($program->department?->school)
                                    <span class="text-xs font-medium truncate text-slate-400">
                                        {{ $program->department->school->name }}
                                    </span>
                                @endif
                            </div>

                            <h2 class="text-xl font-bold leading-8 transition text-slate-800 group-hover:text-emerald-700">
                                {{ $program->name }}
                            </h2>

                            <div class="mt-4 space-y-2 text-sm text-slate-500">
                                @if($program->department?->school)
                                    <div class="flex items-start gap-2">
                                        <span class="w-2 h-2 mt-1 rounded-full bg-emerald-500 shrink-0"></span>
                                        <span>{{ $program->department->school->name }}</span>
                                    </div>
                                @endif

                                @if($program->department)
                                    <div class="flex items-start gap-2">
                                        <span class="w-2 h-2 mt-1 rounded-full bg-sky-500 shrink-0"></span>
                                        <span>{{ $program->department->name }}</span>
                                    </div>
                                @endif
                            </div>

                            @if(!empty($program->description))
                                <p class="mt-5 text-sm leading-7 text-slate-600">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($program->description), 120) }}
                                </p>
                            @else
                                <p class="mt-5 text-sm leading-7 text-slate-400">
                                    Энэхүү хөтөлбөрийн дэлгэрэнгүй мэдээллийг үзэх боломжтой.
                                </p>
                            @endif

                            <div class="pt-5 mt-6 border-t border-slate-100">
                                <a href="{{ route('programs.show', $program->id) }}"
                                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-white transition rounded-xl bg-emerald-600 hover:bg-emerald-700">
                                    Дэлгэрэнгүй
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-10 text-center bg-white border shadow-sm rounded-3xl border-slate-200">
                <h3 class="text-xl font-semibold text-slate-700">
                    Хөтөлбөр олдсонгүй
                </h3>
                <p class="mt-2 text-sm text-slate-500">
                    Одоогоор бүртгэлтэй бакалаврын хөтөлбөр алга байна.
                </p>
            </div>
        @endif

    </div>
</section>
@endsection