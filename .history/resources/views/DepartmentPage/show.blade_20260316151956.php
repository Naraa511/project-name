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


    {{-- ХӨТӨЛБӨРҮҮД SLIDER --}}

    @if($department->programs && $department->programs->count())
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

            <div class="relative px-12">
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

                                    @if($program->degreeType)
                                        <p class="mt-2 text-sm font-medium text-emerald-600">
                                            {{ $program->degreeType->name }}
                                        </p>
                                    @endif

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($program->description ?? 'Энэхүү хөтөлбөрийн дэлгэрэнгүй мэдээллийг үзэх боломжтой.'), 140) }}
                                    </p>

                                    <div class="pt-5 mt-auto">
                                        <a href=""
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

                {{-- OUTSIDE BUTTONS --}}
                <div class="hidden md:block">
                    <button type="button"
                        class="absolute left-0 z-10 flex items-center justify-center w-10 h-10 -translate-y-1/2 bg-white rounded-full shadow-md program-prev top-1/2 text-emerald-600 hover:bg-emerald-50">
                        &#10094;
                    </button>

                    <button type="button"
                        class="absolute right-0 z-10 flex items-center justify-center w-10 h-10 -translate-y-1/2 bg-white rounded-full shadow-md program-next top-1/2 text-emerald-600 hover:bg-emerald-50">
                        &#10095;
                    </button>
                </div>
            </div>
        </div>
    </section>
    @endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const swiperElement = document.querySelector('.programSwiper');

    if (!swiperElement) {
        console.log('programSwiper oldsongui');
        return;
    }

    if (typeof Swiper === 'undefined') {
        console.log('Swiper library achaalagdaagui');
        return;
    }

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
            nextEl: '.program-next',
            prevEl: '.program-prev',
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