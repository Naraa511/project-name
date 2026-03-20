@extends('layouts.university.training') {{-- эсвэл таны main layout --}}
@section('content')

<div class="max-w-6xl p-6 mx-auto">
    <h1 class="text-3xl font-bold text-slate-900">{{ $department->name }}</h1>

    @if($department->description)
        <p class="mt-3 text-slate-600">{{ $department->description }}</p>
    @endif

    <h2 class="mt-10 text-xl font-semibold">Хөтөлбөрүүд</h2>

    <div class="grid gap-4 mt-4 md:grid-cols-2">
        @foreach($department->programs as $program)
            <div class="p-4 bg-white border rounded-xl">
                <div class="font-semibold text-slate-900">{{ $program->name }}</div>
                @if($program->description)
                    <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ $program->description }}</p>
                @endif
            </div>
        @endforeach
    </div>
</div>

@endsection