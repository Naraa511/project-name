@extends('layouts.university.training')

@section('content')

<div class="py-10">
    <div class="max-w-5xl px-4 mx-auto">

        <h1 class="mb-6 text-2xl font-bold">
            Бакалаврын хөтөлбөрүүд
        </h1>

        <div class="p-6 bg-white rounded-lg shadow">

            <ul class="space-y-3">

                @foreach($programs as $program)

                    <li class="pb-2 border-b">

                        <a href="{{ route('departments.show', $program->department_id) }}"
                           class="text-lg text-indigo-600 hover:underline">

                            {{ $program->name }}

                        </a>

                        <div class="text-sm text-gray-500">
                            {{ $program->department?->school?->name }}
                            →
                            {{ $program->department?->name }}
                        </div>

                    </li>

                @endforeach

            </ul>

        </div>

    </div>
</div>

<!-- @endsection -->