@extends('DepartmentPage.layout')

@section('content')

<div class="department-page">

    {{-- Department Header --}}
    <section class="py-5 text-center department-header">
        <h1 class="department-title">
            {{ $department->name ?? 'Department Name' }}
        </h1>
        <p class="department-subtitle">
            Welcome to the official department website
        </p>
    </section>


    {{-- Navigation Menu --}}
    <section class="container mb-5 department-menu">
        @include('DepartmentPage.partials.menu', ['menus' => $menus])
    </section>


    {{-- About Section --}}
    <section class="container mb-5 department-about">
        <div class="p-4 shadow-sm card">
            <h3>About the Department</h3>
            <p>
                {{ $department->description ?? 'This department focuses on education, research, and innovation in its academic field.' }}
            </p>
        </div>
    </section>


    {{-- Quick Links --}}
    <section class="container mb-5 department-links">
        <h3 class="mb-3">Quick Links</h3>

        <div class="row">

            <div class="col-md-4">
                <div class="p-3 text-center shadow-sm card">
                    <h5>Programs</h5>
                    <p>View academic programs</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 text-center shadow-sm card">
                    <h5>Faculty</h5>
                    <p>Meet our professors</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 text-center shadow-sm card">
                    <h5>Research</h5>
                    <p>Explore research projects</p>
                </div>
            </div>

        </div>
    </section>


    {{-- Latest News --}}
    <section class="container mb-5 department-news">
        <h3 class="mb-3">Latest News</h3>

        <div class="p-3 shadow-sm card">
            <p>No announcements yet.</p>
        </div>
    </section>

</div>

@endsection
