@extends('layouts.university.index')

@section('content')
<section class="min-h-screen py-10 bg-slate-50">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">

        <div class="p-6 mb-6 bg-white border rounded-3xl border-slate-200">
            <h1 class="text-2xl font-bold tracking-tight text-emerald-600 sm:text-3xl">
                БАКАЛАВРЫН ХӨТӨЛБӨР
            </h1>
        </div>

        <div class="p-4 mb-6 bg-white border shadow-sm rounded-2xl border-slate-200">
            <form method="GET" action="{{ route('programs.list') }}">
                <div class="flex flex-col gap-3 sm:flex-row">
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Хөтөлбөрийн нэрээр хайх..."
                        class="w-full px-4 py-3 text-sm transition border outline-none rounded-xl border-slate-300 text-slate-700 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    >
                    <button
                        type="submit"
                        class="px-5 py-3 text-sm font-medium text-white transition rounded-xl bg-emerald-600 hover:bg-emerald-700"
                    >
                        Хайх
                    </button>
                    <a
                        href="{{ route('programs.list') }}"
                        class="inline-flex items-center justify-center w-full px-5 py-3 text-sm font-medium transition border rounded-2xl border-slate-200 text-slate-700 hover:bg-slate-50 xl:w-auto"
                    >
                        Арилгах
                    </a>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3">
            <button type="button"
                class="px-6 py-4 text-lg font-medium border tab-btn active-tab rounded-2xl border-emerald-500 bg-emerald-50 text-emerald-600"
                data-tab="day">
                Өдрийн сургалт
            </button>

            <button type="button"
                class="px-6 py-4 text-lg font-medium transition bg-white border tab-btn rounded-2xl border-slate-300 text-slate-600 hover:border-emerald-500 hover:text-emerald-600"
                data-tab="dual">
                Хос хөтөлбөр
            </button>

            <button type="button"
                class="px-6 py-4 text-lg font-medium transition bg-white border tab-btn rounded-2xl border-slate-300 text-slate-600 hover:border-emerald-500 hover:text-emerald-600"
                data-tab="evening">
                Орой, Эчнээ
            </button>
        </div>

        <div class="bg-white border shadow-sm rounded-3xl border-slate-200">
            <div id="tab-day" class="p-6 tab-panel">
                @if($dayPrograms->count())
                    <div class="grid gap-x-10 gap-y-4 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($dayPrograms as $program)
                            <a href="{{ route('programs.show', $program->id) }}"
                               class="flex items-start gap-4 px-3 py-2 transition group rounded-xl hover:bg-slate-50">
                                <span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-slate-300 group-hover:bg-emerald-500"></span>
                                <span class="text-lg text-slate-800 group-hover:text-emerald-700">
                                    {{ $program->name }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-slate-500">Өдрийн сургалтын хөтөлбөр олдсонгүй.</p>
                @endif
            </div>

            <div id="tab-dual" class="hidden p-6 tab-panel">
                @if($dualPrograms->count())
                    <div class="grid gap-x-10 gap-y-4 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($dualPrograms as $program)
                            <a href="{{ route('programs.show', $program->id) }}"
                               class="flex items-start gap-4 px-3 py-2 transition group rounded-xl hover:bg-slate-50">
                                <span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-slate-300 group-hover:bg-emerald-500"></span>
                                <span class="text-lg text-slate-800 group-hover:text-emerald-700">
                                    {{ $program->name }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-slate-500">Хос хөтөлбөр олдсонгүй.</p>
                @endif
            </div>

            <div id="tab-evening" class="hidden p-6 tab-panel">
                @if($eveningPrograms->count())
                    <div class="grid gap-x-10 gap-y-4 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($eveningPrograms as $program)
                            <a href="{{ route('programs.show', $program->id) }}"
                               class="flex items-start gap-4 px-3 py-2 transition group rounded-xl hover:bg-slate-50">
                                <span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-slate-300 group-hover:bg-emerald-500"></span>
                                <span class="text-lg text-slate-800 group-hover:text-emerald-700">
                                    {{ $program->name }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-slate-500">Орой, Эчнээ хөтөлбөр олдсонгүй.</p>
                @endif
            </div>
        </div>

    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.tab-btn');
    const panels = document.querySelectorAll('.tab-panel');

    buttons.forEach(button => {
        button.addEventListener('click', function () {
            const tab = this.dataset.tab;

            buttons.forEach(btn => {
                btn.classList.remove('border-emerald-500', 'text-emerald-600', 'bg-emerald-50');
                btn.classList.add('border-slate-300', 'text-slate-600', 'bg-white');
            });

            panels.forEach(panel => panel.classList.add('hidden'));

            this.classList.remove('border-slate-300', 'text-slate-600', 'bg-white');
            this.classList.add('border-emerald-500', 'text-emerald-600', 'bg-emerald-50');

            document.getElementById('tab-' + tab).classList.remove('hidden');
        });
    });
});
</script>
@endpush
@endsection