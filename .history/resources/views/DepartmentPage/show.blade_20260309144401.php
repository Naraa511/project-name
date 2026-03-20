@extends('DepartmentPage.index')

@section('content')
    <h1>{{ $department->name }}</h1>

    @include('DepartmentPage.partials.menu', ['menus' => $menus])
@endsection