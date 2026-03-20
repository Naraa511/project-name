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
               
            </div>
        </section>
    @endif



@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const swiperEl = document.querySelector('.programSwiper');

        if (!swiperEl) {
            console.log('programSwiper element oldsongui');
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
                nextEl: '.programSwiper .swiper-button-next',
                prevEl: '.programSwiper .swiper-button-prev',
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