@extends('layouts.university.index')

@section('content')
<section class="min-h-screen py-12 bg-gradient-to-b from-slate-50 via-white to-slate-100">
    <div class="max-w-5xl px-4 mx-auto sm:px-6 lg:px-8">

        <div class="mb-10 text-center">
            <p class="text-sm font-semibold tracking-[0.25em] uppercase text-emerald-600">
                Хөтөлбөрүүд
            </p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-800 sm:text-4xl">
                Бакалаврын хөтөлбөрүүд
            </h1>
            <p class="max-w-2xl mx-auto mt-4 text-sm leading-7 text-slate-500 sm:text-base">
                Хөтөлбөрийн нэрээр хайж, дэлгэрэнгүй мэдээлэлтэй танилцана уу.
            </p>
        </div>

        <div class="p-4 mb-6 bg-white border shadow-sm rounded-2xl border-slate-200">
            <form method="GET" action="{{ route('programs.list') }}">
                <div class="flex flex-col gap-3 sm:flex-row">
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Хөтөлбөрийн нэрээр хайх..."
                        class="w-full px-4 py-3 text-sm transition border shadow-sm outline-none rounded-xl border-slate-300 text-slate-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    >

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center px-5 py-3 text-sm font-medium text-white transition rounded-xl bg-emerald-600 hover:bg-emerald-700"
                    >
                        Хайх
                    </button>
                </div>
            </form>
        </div>

        <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
            @if($programs->count())
                <div class="divide-y divide-slate-100">
                    @foreach($programs as $program)
                        <a href="{{ route('programs.show', $program->id) }}"
                           class="flex items-center justify-between px-5 py-4 transition group hover:bg-slate-50">
                            <span class="text-base font-medium text-slate-700 group-hover:text-emerald-700">
                                {{ $program->name }}
                            </span>

                            <span class="transition text-slate-300 group-hover:text-emerald-600">
                                →
                            </span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="px-6 py-12 text-center">
                    <h3 class="text-lg font-semibold text-slate-700">
                        Хөтөлбөр олдсонгүй
                    </h3>
                    <p class="mt-2 text-sm text-slate-500">
                        Хайлтын үр дүнд тохирох хөтөлбөр байхгүй байна.
                    </p>
                </div>
            @endif
        </div>

        @if(method_exists($programs, 'links'))
            <div class="mt-6">
                {{ $programs->links() }}
            </div>
        @endif

    </div>
</section>
@endsection