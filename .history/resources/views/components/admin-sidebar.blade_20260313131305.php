<aside class="lg:col-span-2">
    @php
        $menuItems = [
            [
                'label' => 'Сургууль',
                'route' => 'admin.schools.index',
                'icon' => '
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422A12.083 12.083 0 0112 20.055a12.083 12.083 0 01-6.16-9.477L12 14z"/>
                    </svg>
                ',
            ],
            [
                'label' => 'Тэнхим',
                'route' => 'admin.departments.index',
                'icon' => '
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7h18M6 11h12M9 15h6M4 4h16v16H4z"/>
                    </svg>
                ',
            ],
            [
                'label' => 'Хэрэглэгчид',
                'route' => 'admin.users.index',
                'icon' => '
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20a4 4 0 00-8 0m8 0H5m12 0h2m-6-8a4 4 0 110-8 4 4 0 010 8z"/>
                    </svg>
                ',
            ],
            [
                'label' => 'Хөтөлбөрүүд',
                'route' => 'admin.programs.index',
                'icon' => '
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 6h11M8 12h11M8 18h11M3 6h.01M3 12h.01M3 18h.01"/>
                    </svg>
                ',
            ],
            [
                'label' => 'Тэнхимийн цэс',
                'route' => 'department-menus.index',
                'icon' => '
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h10"/>
                    </svg>
                ',
            ],
        ];

        $isActive = function ($routeName) {
            return request()->routeIs($routeName) || request()->routeIs(str_replace('.index', '.*', $routeName));
        };
    @endphp

    <aside class="sticky top-6">
        <div class="overflow-hidden border shadow-sm bg-white/95 backdrop-blur rounded-3xl border-slate-200">
            <div class="px-4 pt-5 pb-3">
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center w-10 h-10 text-white shadow-sm rounded-2xl bg-slate-900">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7l9-4 9 4-9 4-9-4zm0 5l9 4 9-4m-18 5l9 4 9-4"/>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-semibold tracking-[0.2em] uppercase text-slate-400">
                            Admin
                        </p>
                        <h3 class="text-sm font-bold text-slate-800">
                            Удирдлагын цэс
                        </h3>
                    </div>
                </div>
            </div>

            <nav class="px-3 pb-3 space-y-1.5">
                @foreach($menuItems as $item)
                    @php $active = $isActive($item['route']); @endphp

                    <a href="{{ route($item['route']) }}"
                       class="group flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-medium transition-all duration-200
                       {{ $active
                            ? 'bg-slate-900 text-white shadow-sm'
                            : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">

                        <span class="flex items-center justify-center w-9 h-9 rounded-xl transition
                            {{ $active
                                ? 'bg-white/10 text-white'
                                : 'bg-slate-100 text-slate-500 group-hover:bg-white group-hover:text-slate-800' }}">
                            {!! $item['icon'] !!}
                        </span>

                        <span class="truncate">{{ $item['label'] }}</span>

                        @if($active)
                            <span class="w-2 h-2 ml-auto rounded-full bg-white/80"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="px-3 pb-3">
                <div class="p-3 border rounded-2xl bg-slate-50 border-slate-200">
                    <p class="text-xs font-medium leading-5 text-slate-500">
                        Системийн үндсэн өгөгдөл болон хэрэглэгчдийг эндээс удирдана.
                    </p>
                </div>
            </div>
        </div>
    </aside>
</aside>