<header class="w-full bg-white border-b border-gray-200">
    <div class="px-6 mx-auto max-w-7xl">
        <div class="flex items-center justify-between h-20">

            {{-- Left: Logo + Title --}}
            <a href="{{ url('/https://muls.edu.mn/img/logo_muls.png') }}" class="flex items-center gap-3">
                <img
                    src="{{ asset('images/muls-logo.png') }}"
                    alt="MULS"
                    class="object-contain w-12 h-12"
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

            {{-- Right: Menu --}}
            <nav class="flex items-center gap-8">
                {{-- Button --}}
                <a
                    href="{{ url('/admission') }}"
                    class="inline-flex items-center justify-center h-10 px-6 text-sm font-semibold text-white transition bg-pink-500 rounded-md hover:bg-pink-600"
                >
                    ЭЛСЭЛТИЙН БҮРТГЭЛ
                </a>

                {{-- Links --}}
                <a href="{{ url('/structure') }}"
                   class="text-sm text-gray-500 transition hover:text-gray-900">
                    Бүтэц бүрэлдэхүүн
                </a>

                <a href="{{ url('/graduates') }}"
                   class="text-sm text-gray-500 transition hover:text-gray-900">
                    Төгсөгчид
                </a>

                {{-- Language flag --}}
                <a href="{{ url('/lang/en') }}" class="flex items-center">
                    <img
                        src="{{ asset('images/flags/uk.png') }}"
                        alt="English"
                        class="object-cover w-5 h-5 rounded-full"
                    />
                </a>
            </nav>
        </div>
    </div>
</header>