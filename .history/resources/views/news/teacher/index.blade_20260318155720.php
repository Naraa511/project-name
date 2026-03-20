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

    <div class="py-10">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="px-4 py-3 mb-6 text-sm font-medium text-green-700 border border-green-200 rounded-2xl bg-green-50">
                    {{ session('success') }}
                </div>
            @endif

            <div class="p-5 mb-6 bg-white border shadow-sm rounded-3xl border-slate-200">
                <form method="GET" action="{{ route('admin.news.index') }}">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                        <div>
                            <label class="block mb-1 text-sm font-medium text-slate-700">Хайх</label>
                            <input
                                type="text"
                                name="q"
                                value="{{ $q ?? '' }}"
                                placeholder="Мэдээний нэр..."
                                class="w-full px-4 py-2.5 border rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500"
                            >
                        </div>

                        <div>
                            <label class="block mb-1 text-sm font-medium text-slate-700">Тэнхим</label>
                            <select
                                name="department_id"
                                class="w-full px-4 py-2.5 border rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500"
                            >
                                <option value="">Бүгд</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" @selected(($departmentId ?? '') == $department->id)>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block mb-1 text-sm font-medium text-slate-700">Мэдээний төрөл</label>
                            <select
                                name="news_type_id"
                                class="w-full px-4 py-2.5 border rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500"
                            >
                                <option value="">Бүгд</option>
                                @foreach($newsTypes as $type)
                                    <option value="{{ $type->id }}" @selected(($newsTypeId ?? '') == $type->id)>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-end gap-2">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center w-full px-4 py-2.5 text-sm font-medium text-white transition rounded-xl bg-sky-600 hover:bg-sky-700"
                            >
                                Шүүх
                            </button>

                            <a
                                href="{{ route('admin.news.index') }}"
                                class="inline-flex items-center justify-center w-full px-4 py-2.5 text-sm font-medium transition border rounded-xl border-slate-300 text-slate-700 hover:bg-slate-50"
                            >
                                Цэвэрлэх
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                <div class="px-5 py-4 border-b bg-slate-50 border-slate-200">
                    <h3 class="text-sm font-semibold tracking-wide uppercase text-slate-500">
                        Мэдээ
                    </h3>
                </div>

                @if($newsList->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Зураг</th>
                                    <th class="px-4 py-3 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Нэр</th>
                                    <th class="px-4 py-3 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Тэнхим</th>
                                    <th class="px-4 py-3 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Төрөл</th>
                                    <th class="px-4 py-3 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Төлөв</th>
                                    <th class="px-4 py-3 text-xs font-semibold tracking-wider text-left uppercase text-slate-500">Огноо</th>
                                    <th class="px-4 py-3 text-xs font-semibold tracking-wider text-right uppercase text-slate-500">Үйлдэл</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($newsList as $news)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-4 py-3">
                                            @if($news->image)
                                                <img
                                                    src="{{ asset('storage/' . $news->image) }}"
                                                    alt="{{ $news->name }}"
                                                    class="object-cover w-16 h-12 border rounded-lg border-slate-200"
                                                >
                                            @else
                                                <div class="flex items-center justify-center w-16 h-12 text-xs border rounded-lg border-slate-200 text-slate-400 bg-slate-50">
                                                    No image
                                                </div>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3">
                                            <div class="font-semibold text-slate-800">{{ $news->name }}</div>
                                            <div class="mt-1 text-xs text-slate-500 line-clamp-2">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($news->content), 80) ?: 'Тайлбар байхгүй' }}
                                            </div>
                                        </td>

                                        <td class="px-4 py-3 text-sm text-slate-700">
                                            {{ $news->department->name ?? '-' }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-slate-700">
                                            {{ $news->newsType->name ?? '-' }}
                                        </td>

                                        <td class="px-4 py-3">
                                            @if($news->published_at)
                                                <span class="inline-flex px-2.5 py-1 text-xs font-semibold text-green-700 rounded-full bg-green-100">
                                                    Нийтлэгдсэн
                                                </span>
                                            @else
                                                <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full text-amber-700 bg-amber-100">
                                                    Ноорог
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 text-sm text-slate-600">
                                            <div>{{ $news->created_at?->format('Y-m-d') }}</div>
                                            @if($news->published_at)
                                                <div class="text-xs text-slate-400">
                                                    Pub: {{ $news->published_at->format('Y-m-d H:i') }}
                                                </div>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3">
                                            <div class="flex items-center justify-end gap-2">
                                                <a
                                                    href="{{ route('admin.news.edit', $news) }}"
                                                    class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium transition border rounded-xl border-slate-300 text-slate-700 hover:bg-slate-50"
                                                >
                                                    Засах
                                                </a>

                                                <form
                                                    action="{{ route('admin.news.destroy', $news) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Энэ мэдээг устгахдаа итгэлтэй байна уу?')"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium text-white transition rounded-xl bg-rose-600 hover:bg-rose-700"
                                                    >
                                                        Устгах
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="px-5 py-4 border-t border-slate-200">
                        {{ $newsList->links() }}
                    </div>
                @else
                    <div class="px-6 py-16 text-center">
                        <h4 class="text-lg font-semibold text-slate-700">Мэдээ олдсонгүй</h4>
                        <p class="mt-2 text-sm text-slate-500">Шүүлтээ өөрчилж үзэх эсвэл шинэ мэдээ нэмнэ үү.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>