@extends('DepartmentPage.layout')

@section('content')

    @include('DepartmentPage.partials.menu', [
        'menus' => $menus,
        'department' => $department
    ])
<!-- homepage -->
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

                <div class="flex flex-wrap gap-3 mt-8">
                    @if($menus->count())
                        <a href="{{ $menus->first()->url ?: route('departments.menu.show', [$department, $menus->first()->id]) }}"
                           class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold transition bg-white text-emerald-800 rounded-2xl hover:bg-emerald-50">
                            Дэлгэрэнгүй үзэх
                        </a>
                    @endif

                    <a href="#about"
                       class="inline-flex items-center justify-center px-6 py-3 text-sm font-semibold text-white transition border rounded-2xl border-white/20 bg-white/10 hover:bg-white/15">
                        Танилцуулга
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-12 bg-slate-50">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">

                <div class="p-6 bg-white border shadow-sm rounded-3xl border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-800">Тэнхимийн тухай</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">
                        {{ $department->name }} тэнхимийн ерөнхий танилцуулга, үйл ажиллагааны чиглэл, сургалт судалгааны талаарх мэдээллийг энд байрлуулж болно.
                    </p>
                </div>

                <div class="p-6 bg-white border shadow-sm rounded-3xl border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-800">Хөтөлбөрүүд</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">
                        Тэнхимийн харьяалах хөтөлбөрүүдийн товч мэдээлэл, элсэгчдэд зориулсан танилцуулгыг оруулж болно.
                    </p>
                </div>

                <div class="p-6 bg-white border shadow-sm rounded-3xl border-slate-200">
                    <h3 class="text-lg font-semibold text-slate-800">Холбоо барих</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">
                        Утас, и-мэйл, байршил, хаяг зэрэг холбоо барих мэдээллийг энд харуулж болно.
                    </p>
                </div>

            </div>
        </div>
    </section>

    @if($menus->count())
        <section class="py-12">
            <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-slate-800">Тэнхимийн цэс</h2>
                    <p class="mt-2 text-sm text-slate-500">Доорх хэсгүүдээр дэлгэрэнгүй мэдээлэл үзнэ үү.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($menus as $menu)
                        <a href="{{ $menu->url ?: route('departments.menu.show', [$department, $menu->id]) }}"
                           class="block p-6 transition bg-white border shadow-sm rounded-3xl border-slate-200 hover:shadow-md hover:bg-slate-50">
                            <h3 class="text-lg font-semibold text-slate-800">{{ $menu->name }}</h3>

                            @if(!empty($menu->description))
                                <p class="mt-2 text-sm text-slate-500">
                                    {{ $menu->description }}
                                </p>
                            @else
                                <p class="mt-2 text-sm text-slate-500">
                                    Дэлгэрэнгүй мэдээлэл үзэх
                                </p>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection