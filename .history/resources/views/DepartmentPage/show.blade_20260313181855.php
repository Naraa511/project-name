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

    {{-- ХӨТӨЛБӨРҮҮД SLIDER --}}
    @if(isset($programs) && $programs->count())
        <section id="programs" class="bg-white py-14">
            <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="flex flex-col gap-4 mb-8 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold tracking-[0.2em] uppercase text-emerald-600">
                            Хөтөлбөрүүд
                        </p>
                        <h2 class="mt-2 text-2xl font-bold text-slate-800 sm:text-3xl">
                            {{ $department->name }} тэнхимийн хөтөлбөрүүд
                        </h2>
                        <p class="mt-2 text-sm text-slate-500">
                            Манай тэнхимийн хэрэгжүүлж буй хөтөлбөрүүдтэй танилцана уу.
                        </p>
                    </div>
                </div>

                <div class="relative">
                    <div class="swiper programSwiper !pb-14">
                        <div class="swiper-wrapper">
                            @foreach($programs as $program)
                                <div class="h-auto swiper-slide">
                                    <div class="flex flex-col h-full p-6 transition-all duration-300 border shadow-sm bg-slate-50 rounded-3xl border-slate-200 hover:shadow-lg hover:-translate-y-1">

                                        @if(!empty($program->image))
                                            <img
                                                src="{{ asset('storage/' . $program->image) }}"
                                                alt="{{ $program->name }}"
                                                class="object-cover w-full mb-5 h-52 rounded-2xl"
                                            >
                                        @else
                                            <div class="flex items-center justify-center w-full mb-5 text-sm h-52 rounded-2xl bg-slate-100 text-slate-400">
                                                Зураг байхгүй
                                            </div>
                                        @endif

                                        <h3 class="text-xl font-semibold text-slate-800">
                                            {{ $program->name }}
                                        </h3>

                                        @if(!empty($program->degree))
                                            <p class="mt-2 text-sm font-medium text-emerald-600">
                                                {{ $program->degree }}
                                            </p>
                                        @endif

                                        <p class="mt-3 text-sm leading-7 text-slate-600">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($program->description ?? 'Энэхүү хөтөлбөрийн дэлгэрэнгүй мэдээллийг үзэх боломжтой.'), 140) }}
                                        </p>

                                        <div class="pt-5 mt-auto">
                                            <a href="{{ route('programs.show', $program->id) }}"
                                               class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white transition rounded-xl bg-emerald-600 hover:bg-emerald-700">
                                                Дэлгэрэнгүй
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-8 swiper-pagination"></div>
                    </div>

                    <div class="hidden md:block">
                        <div class="swiper-button-prev !left-[-8px] !text-emerald-600"></div>
                        <div class="swiper-button-next !right-[-8px] !text-emerald-600"></div>
                    </div>
                </div>
            </div>
        </section>
    @endif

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

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new Swiper('.programSwiper', {
                slidesPerView: 1,
                spaceBetween: 20,
                loop: true,
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.programSwiper .swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                breakpoints: {
                    640: {
                        slidesPerView: 2,
                    },
                    1024: {
                        slidesPerView: 3,
                    }
                }
            });
        });
    </script>
@endpush