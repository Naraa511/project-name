@extends('DepartmentPage.layout')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">{{ $department->name }}</h1>

    @include('DepartmentPage.partials.menu', ['menus' => $menus])
@dd($menus)
    <div class="overflow-hidden bg-gray-100 rounded-xl">
            <img src="{{ asset('department_banner.jpg') }}" 
                class="object-cover w-full h-[320px]" 
                alt="Department Banner">
    </div>
@endsection