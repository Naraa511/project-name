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

{{-- NEWS SLIDER --}}
<section id="news" class="py-14 bg-slate-50">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900">
                    Мэдээ, мэдээлэл
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $department->name }} тэнхимийн сүүлийн мэдээнүүд
                </p>
            </div>

            <a href="{{ route('departments.public.show', $department) }}#news"
               class="items-center hidden gap-2 text-lg font-semibold transition text-slate-800 sm:inline-flex hover:text-emerald-600">
                Бүгдийг үзэх
                <span>→</span>
            </a>
        </div>

        @if($newsTypes->count())
            <div class="flex flex-wrap gap-2 mb-6">
                <a href="{{ route('departments.public.show', $department) }}#news"
                   class="inline-flex items-center px-4 py-2 text-sm font-medium transition border rounded-full
                          {{ !request('type') ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' }}">
                    Бүгд
                </a>

                @foreach($newsTypes as $type)
                    <a href="{{ route('departments.public.show', [$department, 'type' => $type->id]) }}#news"
                       class="inline-flex items-center px-4 py-2 text-sm font-medium transition border rounded-full
                              {{ request('type') == $type->id ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' }}">
                        {{ $type->name }}
                    </a>
                @endforeach
            </div>
        @endif

        @if($newsList->count())
            <div class="relative">
                <div class="swiper newsSwiper !pb-6">
                    <div class="swiper-wrapper">
                        @foreach($newsList as $news)
                            <div class="swiper-slide !h-auto">
                                <article class="overflow-hidden transition bg-white border shadow-sm group rounded-2xl border-slate-200 hover:shadow-lg">
                                    <div class="relative overflow-hidden">
                                        @if($news->image)
                                            <img
                                                src="{{ asset('storage/' . $news->image) }}"
                                                alt="{{ $news->name }}"
                                                class="object-cover w-full h-[240px] transition duration-500 group-hover:scale-105"
                                            >
                                        @else
                                            <div class="flex items-center justify-center w-full h-[240px] text-sm bg-slate-100 text-slate-400">
                                                Зураг байхгүй
                                            </div>
                                        @endif

                                        @if($news->published_at)
                                            <div class="absolute px-3 py-1 text-sm font-semibold bg-white rounded-md shadow top-3 right-3 text-slate-800">
                                                {{ $news->published_at->format('m/d') }}
                                            </div>
                                        @endif

                                        @if($news->newsType)
                                            <div class="absolute left-0 px-3 py-2 text-sm font-medium text-white bg-red-500 bottom-3">
                                                {{ $news->newsType->name }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="p-4">
                                        <h3 class="text-[18px] font-bold leading-7 text-slate-900 line-clamp-2 min-h-[56px]">
                                            <a href="{{ route('news.show', $news) }}" class="transition hover:text-emerald-600">
                                                {{ $news->name }}
                                            </a>
                                        </h3>

                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ $department->name }}
                                        </p>

                                        <p class="mt-3 text-sm leading-6 text-slate-600 line-clamp-2 min-h-[48px]">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($news->content ?? 'Дэлгэрэнгүй мэдээллийг үзэх боломжтой.'), 90) }}
                                        </p>

                                        <div class="flex items-center justify-between mt-4">
                                            <span class="text-sm text-slate-400">
                                                @if($news->published_at)
                                                    {{ $news->published_at->format('Y-m-d') }}
                                                @else
                                                    Нийтлээгүй
                                                @endif
                                            </span>

                                            <a href="{{ route('news.show', $news) }}"
                                               class="text-sm font-semibold transition text-emerald-600 hover:text-emerald-700">
                                                Дэлгэрэнгүй
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- navigation buttons --}}
                <button type="button"
                    class="news-prev absolute left-2 top-[38%] z-10 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-red-400 text-white shadow-lg transition hover:bg-red-500 md:left-4">
                    <span class="text-2xl leading-none">‹</span>
                </button>

                <button type="button"
                    class="news-next absolute right-2 top-[38%] z-10 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-red-400 text-white shadow-lg transition hover:bg-red-500 md:right-4">
                    <span class="text-2xl leading-none">›</span>
                </button>
            </div>
        @else
            <div class="px-6 py-16 text-center bg-white border border-dashed rounded-3xl border-slate-300">
                <h3 class="text-lg font-semibold text-slate-700">
                    Энэ ангилалд мэдээ алга байна
                </h3>
                <p class="mt-2 text-sm text-slate-500">
                    Өөр ангилал сонгох эсвэл дараа дахин шалгана уу.
                </p>

                @if(request('type'))
                    <a href="{{ route('departments.public.show', $department) }}#news"
                       class="inline-flex items-center justify-center px-4 py-2 mt-5 text-sm font-medium text-white transition rounded-xl bg-emerald-600 hover:bg-emerald-700">
                        Бүх мэдээг харах
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>

    {{-- ХӨТӨЛБӨРҮҮД SLIDER --}}
    @if($department->programs && $department->programs->count())
    <section id="programs" class="bg-white py-14">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="mb-8 text-center">
                <h2 class="text-2xl font-semibold text-slate-800 sm:text-3xl">
                    Хөтөлбөрүүд
                </h2>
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
    const programElement = document.querySelector('.programSwiper');
    const newsElement = document.querySelector('.newsSwiper');

    if (typeof Swiper === 'undefined') {
        console.log('Swiper library achaalagdaagui');
        return;
    }

    if (programElement) {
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
    }

    if (newsElement) {
        new Swiper('.newsSwiper', {
            slidesPerView: 1.15,
            spaceBetween: 16,
            loop: false,
            navigation: {
                nextEl: '.news-next',
                prevEl: '.news-prev',
            },
            breakpoints: {
                640: {
                    slidesPerView: 2.2,
                    spaceBetween: 18,
                },
                1024: {
                    slidesPerView: 4.2,
                    spaceBetween: 20,
                },
                1280: {
                    slidesPerView: 5,
                    spaceBetween: 20,
                }
            }
        });
    }
});
</script>
@endpush