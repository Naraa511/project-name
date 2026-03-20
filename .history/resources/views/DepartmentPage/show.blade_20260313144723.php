@extends('DepartmentPage.layout')

@section('content')

    @include('DepartmentPage.partials.menu', [
        'menus' => $menus,
        'department' => $department
    ])

    <div class="py-10">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                <div class="px-6 py-5 border-b bg-slate-50 border-slate-100 sm:px-8">
                    <h1 class="text-2xl font-bold text-slate-800">{{ $menu->name }}</h1>
                </div>

                <div class="px-6 py-6 prose max-w-none sm:px-8">
                    {!! $menu->content !!}
                </div>
            </div>
        </div>
    </div>

@endsection