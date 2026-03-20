@extends('DepartmentPage.layout')

@section('content')

    @include('DepartmentPage.partials.menu', [
        'menus' => $menus,
        'department' => $department
    ])

    {{-- HERO --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-emerald-900 via-emerald-700 to-green-600">
        <div class="absolute inset-0">
            <div class="absolute rounded-full -top-24 -left-24 h-72 w-72 bg-white/10 blur-3xl"></div>
            <div class="absolute right-0 rounded-full -bottom-20 h-80 w-80 bg-lime-300/10 blur-3xl"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.18),transparent_30%)]"></div>
        </div>

        <div class="relative px-4 py-20 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="grid items-center gap-10 lg:grid-cols-2">
                <div class="max-w-3xl text-white">
                    <span class="inline-flex items-center px-4 py-1.5 text-xs font-semibold tracking-[0.25em] uppercase rounded-full bg-white/10 ring-1 ring-white/20 backdrop-blur">
                        {{ $department->school?->name ?? 'Сургууль' }}
                    </span>

                    <h1 class="mt-6 text-4xl font-bold tracking-tight sm:text-5xl lg:text-6xl">
                        {{ $department->name }}
                    </h1>

                    <p class="max-w-2xl mt-6 text-lg leading-8 text-white/85">
                        Манай тэнхимийн ерөнхий мэдээлэл, хөтөлбөрүүд, сүүлийн үеийн мэдээ болон хэрэгтэй мэдээллүүдийг энэ хуудаснаас хялбархан авах боломжтой.
                    </p>

                    <div class="flex flex-wrap gap-4 mt-8">
                        <a href="#programs"
                           class="inline-flex items-center justify-center px-5 py-3 text-sm font-semibold transition bg-white shadow-lg text-emerald-800 rounded-2xl hover:bg-emerald-50">
                            Хөтөлбөрүүд үзэх
                        </a>

                        @if(isset($newsList) && $newsList->count())
                            <a href="#news"
                               class="inline-flex items-center justify-center px-5 py-3 text-sm font-semibold text-white transition border rounded-2xl border-white/20 bg-white/10 backdrop-blur hover:bg-white/15">
                                Мэдээ үзэх
                            </a>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 lg:grid-cols-1 xl:grid-cols-3">
                    <div class="p-5 text-white border shadow-xl rounded-3xl bg-white/10 border-white/15 backdrop-blur">
                        <p class="text-sm text-white/75">Тэнхим</p>
                        <p class="mt-2 text-2xl font-bold">1</p>
                        <p class="mt-1 text-sm text-white/70">Идэвхтэй мэдээллийн хуудас</p>
                    </div>

                    <div class="p-5 text-white border shadow-xl rounded-3xl bg-white/10 border-white/15 backdrop-blur">
                        <p class="text-sm text-white/75">Хөтөлбөр</p>
                        <p class="mt-2 text-2xl font-bold">{{ $programs->count() ?? 0 }}</p>
                        <p class="mt-1 text-sm text-white/70">Сургалтын хөтөлбөр</p>
                    </div>

                    <div class="p-5 text-white border shadow-xl rounded-3xl bg-white/10 border-white/15 backdrop-blur">
                        <p class="text-sm text-white/75">Мэдээ</p>
                        <p class="mt-2 text-2xl font-bold">{{ $newsList->count() ?? 0 }}</p>
                        <p class="mt-1 text-sm text-white/70">Сүүлийн нийтлэл</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- NEWS SECTION --}}
    @if(isset($newsList) && $newsList->count())
    <section id="news" class="relative py-20 bg-gradient-to-b from-slate-50 to-white">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 mb-10 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="inline-flex items-center px-3 py-1 text-xs font-semibold tracking-widest uppercase rounded-full bg-emerald-100 text-emerald-700">
                        Мэдээ, мэдээлэл
                    </span>
                    <h2 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                        {{ $department->name }} тэнхимийн мэдээнүүд
                    </h2>
                    <p class="mt-3 text-sm leading-7 text-slate-500 sm:text-base">
                        Тэнхимийн хамгийн сүүлийн үеийн онцлох мэдээлэл, үйл ажиллагаа, зарлал болон нийтлэлүүд.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-7 md:grid-cols-2 xl:grid-cols-3">
                @foreach($newsList as $news)
                    <article class="group overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl">
                        <div class="relative overflow-hidden">
                            @if($news->image)
                                <img
                                    src="{{ asset('storage/' . $news->image) }}"
                                    alt="{{ $news->name }}"
                                    class="object-cover w-full transition duration-500 h-60 group-hover:scale-105"
                                >
                            @else
                                <div class="flex items-center justify-center w-full text-sm h-60 bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400">
                                    Зураг байхгүй
                                </div>
                            @endif

                            <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/40 to-transparent"></div>
                        </div>

                        <div class="p-6">
                            <div class="flex flex-wrap items-center gap-2 mb-4">
                                @if($news->newsType)
                                    <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-700">
                                        {{ $news->newsType->name }}
                                    </span>
                                @endif

                                @if($news->published_at)
                                    <span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full bg-slate-100 text-slate-500">
                                        {{ $news->published_at->format('Y-m-d') }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-xl font-bold leading-8 transition text-slate-900 group-hover:text-emerald-700">
                                {{ $news->name }}
                            </h3>

                            <p class="mt-3 text-sm leading-7 text-slate-600">
                                {{ \Illuminate\Support\Str::limit(strip_tags($news->content ?? 'Дэлгэрэнгүй мэдээллийг үзэх боломжтой.'), 145) }}
                            </p>

                            <div class="pt-6 mt-auto">
                                <a href="{{ route('news.show', $news) }}"
                                   class="inline-flex items-center gap-2 text-sm font-semibold transition text-emerald-700 hover:text-emerald-800">
                                    Дэлгэрэнгүй
                                    <svg class="w-4 h-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- PROGRAMS --}}
    @if($department->programs && $department->programs->count())
    <section id="programs" class="py-20 bg-slate-50">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 mb-10 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="inline-flex items-center px-3 py-1 text-xs font-semibold tracking-widest uppercase rounded-full bg-emerald-100 text-emerald-700">
                        Сургалтын хөтөлбөр
                    </span>
                    <h2 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                        Хөтөлбөрүүд
                    </h2>
                    <p class="mt-3 text-sm leading-7 text-slate-500 sm:text-base">
                        Манай тэнхимийн хэрэгжүүлж буй сургалтын хөтөлбөрүүдтэй танилцана уу.
                    </p>
                </div>
            </div>

            <div class="relative px-0 md:px-12">
                <div class="swiper programSwiper !pb-14">
                    <div class="swiper-wrapper">
                        @foreach($programs as $program)
                            <div class="h-auto swiper-slide">
                                <div class="group flex h-full flex-col overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl">
                                    <div class="relative overflow-hidden">
                                        @if(!empty($program->image))
                                            <img
                                                src="{{ asset('storage/' . $program->image) }}"
                                                alt="{{ $program->name }}"
                                                class="object-cover w-full h-56 transition duration-500 group-hover:scale-105"
                                            >
                                        @else
                                            <div class="flex items-center justify-center w-full h-56 text-sm bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400">
                                                Зураг байхгүй
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex flex-col flex-1 p-6">
                                        @if($program->degreeType)
                                            <span class="inline-flex self-start px-3 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-700">
                                                {{ $program->degreeType->name }}
                                            </span>
                                        @endif

                                        <h3 class="mt-4 text-xl font-bold leading-8 text-slate-900 group-hover:text-emerald-700">
                                            {{ $program->name }}
                                        </h3>

                                        <p class="mt-3 text-sm leading-7 text-slate-600">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($program->description ?? 'Энэхүү хөтөлбөрийн дэлгэрэнгүй мэдээллийг үзэх боломжтой.'), 145) }}
                                        </p>

                                        <div class="pt-6 mt-auto">
                                            <a href="{{ route('programs.show', $program->id) }}"
                                               class="inline-flex items-center gap-2 text-sm font-semibold transition text-emerald-700 hover:text-emerald-800">
                                                Дэлгэрэнгүй
                                                <svg class="w-4 h-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8 swiper-pagination"></div>
                </div>

                {{-- NAVIGATION --}}
                <div class="hidden md:block">
                    <button type="button"
                        class="absolute left-0 z-10 flex items-center justify-center w-12 h-12 transition -translate-y-1/2 border rounded-full shadow-lg program-prev top-1/2 border-slate-200 bg-white/95 text-emerald-700 hover:scale-105 hover:bg-emerald-50">
                        &#10094;
                    </button>

                    <button type="button"
                        class="absolute right-0 z-10 flex items-center justify-center w-12 h-12 transition -translate-y-1/2 border rounded-full shadow-lg program-next top-1/2 border-slate-200 bg-white/95 text-emerald-700 hover:scale-105 hover:bg-emerald-50">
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

    if (!swiperElement || typeof Swiper === 'undefined') {
        return;
    }

    new Swiper('.programSwiper', {
        slidesPerView: 1,
        spaceBetween: 24,
        loop: true,
        autoplay: {
            delay: 3200,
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