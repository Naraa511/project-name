@extends('DepartmentPage.layout')

@section('content')

    @include('DepartmentPage.partials.menu', [
        'menus' => $menus,
        'department' => $department
    ])


    <section class="relative overflow-hidden bg-gradient-to-r from-emerald-700 via-green-700 to-emerald-800">
        <div class="px-4 py-16 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="max-w-3xl text-white">
                <p class="text-sm font-semibold tracking-[0.2em] uppercase text-white/80">
                    {{ $department->school?->name ?? 'Сургууль' }}
                </p>

                <h1 class="mt-4 text-4xl font-bold tracking-tight sm:text-5xl">
                    {{ $department->name }}
                </h1>

                <p class="mt-5 text-lg leading-8 text-white/90">
                    Манай тэнхимийн ерөнхий мэдээлэл, хөтөлбөрүүд, мэдээ болон бусад хэрэгтэй мэдээллийг энэ хуудаснаас авах боломжтой.
                </p>
            </div>
        </div>
    </section>



@endsection

