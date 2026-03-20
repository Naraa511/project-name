@extends('DepartmentPage.layout')

@section('content')

    @include('DepartmentPage.partials.menu', [
        'menus' => $menus,
        'department' => $department
    ])
    <div class="py-10">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white border shadow-sm rounded-2xl border-slate-200">
                <div class="px-6 py-6 prose max-w-none sm:px-8">
                    {!! $menu->content !!}
                </div>
            </div>
        </div>
    </div>
<!-- Цэс дотор контентуудыг харуулж байгаа хэсэг-->
@endsection