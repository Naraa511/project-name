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

<section id="news" class="py-14 bg-slate-50">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="mb-8 text-center">
            <h2 class="text-2xl font-semibold text-slate-800 sm:text-3xl">
                Мэдээ, мэдээлэл
            </h2>
            <p class="mt-2 text-sm text-slate-500">
                {{ $department->name }} тэнхимийн сүүлийн мэдээнүүд
            </p>
        </div>

        @if($newsTypes->count())
            <div class="flex flex-wrap justify-center gap-3 mb-8">
                <a href="{{ route('departments.public.show', $department) }}"
                   class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-full border transition
                          {{ !request('type') ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' }}">
                    Бүгд
                </a>

                @foreach($newsTypes as $type)
                    <a href="{{ route('departments.public.show', [$department, 'type' => $type->id]) }}"
                       class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-full border transition
                              {{ request('type') == $type->id ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' }}">
                        {{ $type->name }}
                    </a>
                @endforeach
            </div>
        @endif

        @if($newsList->count())
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach($newsList as $news)
                    <article class="flex flex-col overflow-hidden transition-all duration-300 bg-white border shadow-sm rounded-3xl border-slate-200 hover:-translate-y-1 hover:shadow-lg">
                        @if($news->image)
                            <img
                                src="{{ asset('storage/' . $news->image) }}"
                                alt="{{ $news->name }}"
                                class="object-cover w-full h-56"
                            >
                        @else
                            <div class="flex items-center justify-center w-full h-56 text-sm bg-slate-100 text-slate-400">
                                Зураг байхгүй
                            </div>
                        @endif

                        <div class="flex flex-col flex-1 p-6">
                            <div class="flex items-center gap-2 mb-3">
                                @if($news->newsType)
                                    <span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-700">
                                        {{ $news->newsType->name }}
                                    </span>
                                @endif

                                @if($news->published_at)
                                    <span class="text-xs text-slate-400">
                                        {{ $news->published_at->format('Y-m-d') }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-xl font-semibold leading-8 text-slate-800">
                                {{ $news->name }}
                            </h3>

                            <p class="mt-3 text-sm leading-7 text-slate-600">
                                {{ \Illuminate\Support\Str::limit(strip_tags($news->content ?? 'Дэлгэрэнгүй мэдээллийг үзэх боломжтой.'), 140) }}
                            </p>

                            <div class="pt-5 mt-auto">
                                <a href="{{ route('news.show', $news) }}"
                                   class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white transition rounded-xl bg-emerald-600 hover:bg-emerald-700">
                                    Дэлгэрэнгүй
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="px-6 py-16 text-center bg-white border border-dashed rounded-3xl border-slate-300">
                <div class="flex items-center justify-center w-16 h-16 mx-auto rounded-full bg-slate-100">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 8l-7 5-7-5m14 8H5a2 2 0 01-2-2V8a2 2 0 012-2h14a2 2 0 012 2v6a2 2 0 01-2 2z"/>
                    </svg>
                </div>

                <h3 class="mt-4 text-lg font-semibold text-slate-700">
                    Энэ ангилалд мэдээ алга байна
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Өөр ангилал сонгох эсвэл дараа дахин шалгана уу.
                </p>

                @if(request('type'))
                    <a href="{{ route('departments.public.show', $department) }}"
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