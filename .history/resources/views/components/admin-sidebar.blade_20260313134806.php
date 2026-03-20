<aside class="relative lg:col-span-3">
    <div class="w-20 overflow-hidden transition-all duration-300 bg-white border shadow-lg group dark:bg-gray-800 rounded-2xl border-gray-200/50 hover:w-64">
        
        <div class="px-4 py-4 border-b bg-slate-50 border-slate-100">
            <h3 class="hidden text-sm font-semibold tracking-wide uppercase text-slate-500 group-hover:block">
                Цэс
            </h3>
            <div class="flex justify-center group-hover:hidden">
                <span class="text-lg text-slate-500">☰</span>
            </div>
        </div>

        <nav class="p-2 space-y-1">
            <a href="{{ route('admin.schools.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-xl transition
               {{ request()->routeIs('admin.schools.*')
                    ? 'bg-indigo-100 text-indigo-700 font-semibold shadow-sm'
                    : 'text-slate-700 hover:bg-indigo-50 dark:text-gray-200 dark:hover:bg-gray-700' }}">
                <span class="text-lg">🏫</span>
                <span class="hidden group-hover:inline">Сургууль</span>
            </a>

            <a href="{{ route('admin.departments.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-xl transition
               {{ request()->routeIs('admin.departments.*')
                    ? 'bg-indigo-100 text-indigo-700 font-semibold shadow-sm'
                    : 'text-slate-700 hover:bg-indigo-50 dark:text-gray-200 dark:hover:bg-gray-700' }}">
                <span class="text-lg">🏢</span>
                <span class="hidden group-hover:inline">Тэнхим</span>
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-xl transition
               {{ request()->routeIs('admin.users.*')
                    ? 'bg-indigo-100 text-indigo-700 font-semibold shadow-sm'
                    : 'text-slate-700 hover:bg-indigo-50 dark:text-gray-200 dark:hover:bg-gray-700' }}">
                <span class="text-lg">👤</span>
                <span class="hidden group-hover:inline">Хэрэглэгчид</span>
            </a>

            <a href="{{ route('admin.programs.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-xl transition
               {{ request()->routeIs('admin.programs.*')
                    ? 'bg-indigo-100 text-indigo-700 font-semibold shadow-sm'
                    : 'text-slate-700 hover:bg-indigo-50 dark:text-gray-200 dark:hover:bg-gray-700' }}">
                <span class="text-lg">📘</span>
                <span class="hidden group-hover:inline">Хөтөлбөрүүд</span>
            </a>

            <a href="{{ route('department-menus.index') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-xl transition
               {{ request()->routeIs('department-menus.*')
                    ? 'bg-indigo-100 text-indigo-700 font-semibold shadow-sm'
                    : 'text-slate-700 hover:bg-indigo-50 dark:text-gray-200 dark:hover:bg-gray-700' }}">
                <span class="text-lg">📂</span>
                <span class="hidden group-hover:inline">Тэнхимийн цэс</span>
            </a>
        </nav>
    </div>
</aside>