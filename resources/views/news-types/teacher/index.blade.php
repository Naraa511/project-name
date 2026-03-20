<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-800">
                    Мэдээний төрлүүд
                </h2>
                <p class="text-sm text-slate-500">
                    {{ $department->name }} тэнхимийн мэдээний төрлүүд
                </p>
            </div>

            <a href="{{ route('teacher.news-types.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white transition rounded-xl bg-sky-500 hover:bg-sky-600">
                + Төрөл нэмэх
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">

            {{-- success message --}}
            @if(session('success'))
                <div class="px-4 py-3 mb-6 text-sm font-medium text-green-700 border border-green-200 rounded-2xl bg-green-50">
                    {{ session('success') }}
                </div>
            @endif

            {{-- search --}}
            <div class="p-5 mb-6 bg-white border shadow-sm rounded-3xl border-slate-200">
                <form method="GET" action="{{ route('teacher.news-types.index') }}">
                    <div class="flex flex-col gap-4 sm:flex-row">
                        <div class="flex-1">
                            <label class="block mb-1 text-sm font-medium text-slate-700">Хайх</label>
                            <input
                                type="text"
                                name="q"
                                value="{{ $q ?? '' }}"
                                placeholder="Төрлийн нэр..."
                                class="w-full px-4 py-2.5 border rounded-xl border-slate-300 focus:border-sky-500 focus:ring-sky-500"
                            >
                        </div>

                        <div class="flex items-end gap-2">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-white transition rounded-xl bg-sky-600 hover:bg-sky-700"
                            >
                                Хайх
                            </button>

                            <a
                                href="{{ route('teacher.news-types.index') }}"
                                class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium transition border rounded-xl border-slate-300 text-slate-700 hover:bg-slate-50"
                            >
                                Цэвэрлэх
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            {{-- table --}}
            <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                <div class="px-5 py-4 border-b bg-slate-50 border-slate-200">
                    <h3 class="text-sm font-semibold tracking-wide uppercase text-slate-500">
                        Мэдээний төрөл
                    </h3>
                </div>

                @if($newsTypes->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 text-xs font-semibold text-left uppercase text-slate-500">
                                        #
                                    </th>
                                    <th class="px-4 py-3 text-xs font-semibold text-left uppercase text-slate-500">
                                        Нэр
                                    </th>
                                    <th class="px-4 py-3 text-xs font-semibold text-left uppercase text-slate-500">
                                        Огноо
                                    </th>
                                    <th class="px-4 py-3 text-xs font-semibold text-right uppercase text-slate-500">
                                        Үйлдэл
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach($newsTypes as $newsType)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-4 py-3 text-sm text-slate-500">
                                            {{ $newsTypes->firstItem() + $loop->index }}
                                        </td>

                                        <td class="px-4 py-3">
                                            <div class="font-semibold text-slate-800">
                                                {{ $newsType->name }}
                                            </div>
                                        </td>

                                        <td class="px-4 py-3 text-sm text-slate-600">
                                            {{ $newsType->created_at?->format('Y-m-d H:i') }}
                                        </td>

                                        <td class="px-4 py-3">
                                            <div class="flex items-center justify-end gap-2">
                                                <a
                                                    href="{{ route('teacher.news-types.edit', $newsType) }}"
                                                    class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium transition border rounded-xl border-slate-300 text-slate-700 hover:bg-slate-50"
                                                >
                                                    Засах
                                                </a>

                                                <form
                                                    action="{{ route('teacher.news-types.destroy', $newsType) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Устгахдаа итгэлтэй байна уу?')"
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

                    {{-- pagination --}}
                    <div class="px-5 py-4 border-t border-slate-200">
                        {{ $newsTypes->links() }}
                    </div>
                @else
                    <div class="px-6 py-16 text-center">
                        <h4 class="text-lg font-semibold text-slate-700">
                            Мэдээний төрөл алга байна
                        </h4>
                        <p class="mt-2 text-sm text-slate-500">
                            Шинэ төрөл нэмээд эхэлнэ үү.
                        </p>

                        <a href="{{ route('teacher.news-types.create') }}"
                           class="inline-flex items-center justify-center px-4 py-2 mt-4 text-sm font-medium text-white transition rounded-xl bg-sky-600 hover:bg-sky-700">
                            + Төрөл нэмэх
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>