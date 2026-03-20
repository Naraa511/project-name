<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">Мэдээний жагсаалт</h2>
                <p class="text-sm text-slate-500">Системд бүртгэлтэй бүх мэдээг удирдана.</p>
            </div>

            <a href="{{ route('admin.news.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white transition rounded-xl bg-sky-500 hover:bg-sky-600">
                + Мэдээ нэмэх
            </a>
            <a href="{{ route('teacher.news-types.index') }}"
               class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white transition rounded-xl bg-sky-500 hover:bg-sky-600">
                Мэдээний төрөл удирдах
            </a>
        </div>
    </x-slot>

</x-app-layout>