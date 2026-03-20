<header class="w-full bg-white border-b border-gray-200">
    <div class="px-6 mx-auto max-w-7xl">
        <div class="flex items-center justify-between h-20">

            {{-- Left: Logo + Title --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <img
                    src="{{ asset('muls_logo.png') }}"
                    alt="MULS"
                    class="object-contain w-5 h-5"
                />

                <div class="leading-tight">
                    <div class="text-[14px] font-bold tracking-wide text-green-800">
                        ХӨДӨӨ АЖ АХУЙН ИХ СУРГУУЛЬ
                    </div>
                    <div class="text-[11px] font-semibold tracking-wide text-gray-500 uppercase">
                        MONGOLIAN UNIVERSITY OF LIFE SCIENCES
                    </div>
                </div>
            </a>

            <nav class="flex items-center gap-10">
                {{-- Button --}}
                <a href="#"
                class="inline-flex items-center justify-center px-6 py-2 text-sm font-semibold text-black transition duration-200 bg-pink-600 rounded-md hover:bg-pink-600">
                    ЭЛСЭЛТИЙН БҮРТГЭЛ
                </a>

                {{-- Links --}}
                <a href="{{ url('/') }}"
                   class="text-sm text-gray-500 transition hover:text-gray-900">
                    Бүтэц бүрэлдэхүүн
                </a>

                <a href="{{ url('/') }}"
                   class="text-sm text-gray-500 transition hover:text-gray-900">
                    Төгсөгчид
                </a>
            </nav>
        </div>
    </div>
</header>