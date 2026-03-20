<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen text-gray-900 bg-white">

<header class="w-full bg-white border-b border-gray-200">
    <div class="px-4 mx-auto max-w-7xl sm:px-6">
        <div class="flex items-center justify-between h-16 gap-4 sm:h-20">
            <a href="{{ url('/departments/'.$department->id) }}" class="flex items-center min-w-0 gap-3">
                <img
                    src="{{ asset('muls_logo.png') }}"
                    alt="MULS"
                    class="object-contain w-10 h-10 sm:w-11 sm:h-11 shrink-0"
                />

                <div class="min-w-0 leading-tight">
                    <div class="text-[12px] sm:text-[14px] font-bold tracking-wide text-green-800 truncate">
                        {{ \Illuminate\Support\Str::upper($department->name) }}
                    </div>
                    <div class="text-[10px] sm:text-[11px] font-semibold tracking-wide text-gray-500 uppercase truncate">
                        MONGOLIAN UNIVERSITY OF LIFE SCIENCES
                    </div>
                </div>
            </a>
        </div>
    </div>
</header>

@if($menus->count())
    <nav class="w-full bg-[#15803d] shadow-sm">
        <div class="overflow-x-auto">
            <ul class="flex text-white min-w-max md:grid md:w-full"
                style="grid-template-columns: repeat({{ max($menus->count(), 1) }}, minmax(0, 1fr));">
                @foreach($menus as $menu)
                    <li class="relative group">
                        <a href="{{ $menu->url ?: '#' }}"
                           class="flex items-center justify-center h-16 px-6 text-base font-medium transition whitespace-nowrap hover:bg-green-700">
                            {{ $menu->name }}
                        </a>

                        @if($menu->children->count())
                            <ul class="absolute left-0 z-50 hidden min-w-[220px] overflow-hidden bg-white rounded-b-lg shadow-lg top-full group-hover:block">
                                @foreach($menu->children as $child)
                                    <li>
                                        <a href="{{ $child->url ?: '#' }}"
                                           class="block px-4 py-3 text-sm text-gray-800 transition hover:bg-gray-100">
                                            {{ $child->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>
@endif

<main class="min-h-[500px] bg-gray-50">
    @yield('content')
</main>

<footer class="bg-[#15803d] text-white">
    <div class="px-4 py-10 mx-auto max-w-7xl sm:px-6 lg:px-10">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">
            <div class="flex items-start gap-4 lg:flex-col">
                <img
                    src="{{ asset('footer_logo.png') }}"
                    alt="MULS"
                    class="object-contain w-full h-80 shrink-0"
                />
            </div>

            <div>
                <h3 class="mb-4 text-lg font-semibold">Бүрэлдэхүүн сургууль</h3>
                <ul class="space-y-2 text-[15px] leading-relaxed text-white/95">
                    <li><a href="#" class="hover:underline">Мал эмнэлгийн сургууль</a></li>
                    <li><a href="#" class="hover:underline">Мал аж ахуй, Биотехнологийн сургууль</a></li>
                    <li><a href="#" class="hover:underline">Инженер технологийн сургууль</a></li>
                    <li><a href="#" class="hover:underline">Агроэкологийн сургууль</a></li>
                    <li><a href="#" class="hover:underline">Эдийн засаг бизнесийн сургууль</a></li>
                    <li><a href="#" class="hover:underline">Хэрэглээний шинжлэх ухааны сургууль</a></li>
                </ul>
            </div>

            <div class="space-y-8">
                <div>
                    <h3 class="mb-4 text-lg font-semibold">Салбар сургууль</h3>
                    <ul class="space-y-2 text-[15px] leading-relaxed text-white/95">
                        <li><a href="#" class="hover:underline">Баянхонгор аймаг дахь салбар сургууль</a></li>
                        <li><a href="#" class="hover:underline">Дархан-Уул аймаг дахь салбар сургууль</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="mb-4 text-lg font-semibold">Харьяа политехникийн коллеж</h3>
                    <ul class="space-y-2 text-[15px] leading-relaxed text-white/95">
                        <li><a href="#" class="hover:underline">Булган аймаг дахь политехникийн коллеж</a></li>
                        <li><a href="#" class="hover:underline">Сэлэнгэ аймаг дахь политехникийн коллеж</a></li>
                        <li><a href="#" class="hover:underline">Төв аймаг дахь политехникийн коллеж</a></li>
                    </ul>
                </div>
            </div>

            <div>
                <h3 class="mb-4 text-lg font-semibold">Холбоо барих</h3>
                <ul class="space-y-3 text-[15px] leading-relaxed text-white/95">
                    <li>17029 Улаанбаатар, Хан-Уул дүүрэг, 22-р хороо, Зайсан</li>
                    <li>976-75107777, 976-11-341377</li>
                    <li><a href="mailto:international@muls.edu.mn" class="hover:underline">international@muls.edu.mn</a></li>
                    <li><a href="mailto:info@muls.edu.mn" class="hover:underline">info@muls.edu.mn</a></li>
                    <li><a href="#" class="hover:underline">Санал хүсэлт илгээх</a></li>
                </ul>
            </div>
        </div>

        <div class="flex flex-col gap-2 pt-6 mt-10 text-sm border-t border-white/20 text-white/80 sm:flex-row sm:items-center sm:justify-between">
            <div>© {{ date('Y') }} Монгол Улсын Хөдөө Аж Ахуйн Их Сургууль</div>
            <div class="text-white/70">All rights reserved.</div>
        </div>
    </div>
</footer>

</body>
</html>