@extends('DepartmentPage.layout')

@section('content')

    @include('DepartmentPage.partials.menu', ['menus' => $menus])

@endsection
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">{{ $menu->name }}</h2>
            <p class="mt-1 text-sm text-slate-500">
                {{ $menu->department?->name }}
            </p>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50">
        <div class="max-w-5xl px-4 mx-auto sm:px-6 lg:px-8">
            <div class="p-8 bg-white border shadow-sm rounded-3xl border-slate-200">
                <article class="prose max-w-none prose-slate">
                    {!! $menu->content ?: '<p>Контент байхгүй байна.</p>' !!}
                </article>
            </div>

            @if($menu->children->count())
                <div class="p-6 mt-6 bg-white border shadow-sm rounded-3xl border-slate-200">
                    <h3 class="mb-4 text-lg font-semibold text-slate-800">Дэд цэсүүд</h3>

                    <div class="space-y-2">
                        @foreach($menu->children as $child)
                            <a href="{{ $child->url ? $child->url : route('department-menus.show', $child) }}"
                               class="block px-4 py-3 transition border rounded-2xl border-slate-200 hover:bg-slate-50">
                                {{ $child->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>