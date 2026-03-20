
<aside class="lg:col-span-12">
<div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-xl">
    <nav class="flex items-center gap-2 px-4 py-3">

        <a href="{{ route('admin.schools.index') }}"
           class="px-4 py-2 text-sm font-medium rounded-lg hover:bg-indigo-50">
            Сургууль
        </a>

        <a href="{{ route('admin.departments.index') }}"
           class="px-4 py-2 text-sm font-medium rounded-lg hover:bg-indigo-50">
            Тэнхим
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="px-4 py-2 text-sm font-medium rounded-lg hover:bg-indigo-50">
            Хэрэглэгчид
        </a>

        <a href="{{ route('admin.programs.index') }}"
           class="px-4 py-2 text-sm font-medium rounded-lg hover:bg-indigo-50">
            Хөтөлбөрүүд
        </a>

        <a href="{{ route('department-menus.index') }}"
           class="px-4 py-2 text-sm font-medium rounded-lg hover:bg-indigo-50">
            Тэнхимийн цэс
        </a>

    </nav>
</div>
</aside>
