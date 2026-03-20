                <aside class="lg:col-span-3">
                    <div class="overflow-hidden bg-white border shadow-lg dark:bg-gray-800 rounded-xl border-gray-200/50">
                        <div class="px-5 py-4 border-b bg-slate-50 border-slate-100">
                            <h3 class="text-sm font-semibold tracking-wide uppercase text-slate-500">
                                Цэс
                            </h3>
                        </div>
                        <nav class="p-3 space-y-2">

                            <a href="{{ route('admin.schools.index') }}"
                               class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                               
                                <span>Сургууль</span>
                            </a>

                            <a href="{{ route('admin.departments.index') }}"
                               class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                            
                                <span>Тэнхим</span>
                            </a>

                            <a href="{{ route('admin.users.index') }}"
                               class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                
                                <span>Хэрэглэгчид</span>
                            </a>

                            <a href="{{ route('admin.programs.index') }}"
                               class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                
                                <span>Хөтөлбөрүүд</span>
                            </a>

                            <a href="{{ route('department-menus.index') }}"
                               class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                
                                <span>Тэнхимийн цэс</span>
                            </a>
                            <a href="{{ route('news.index') }}"
                               class="flex items-center gap-3 px-3 py-2 transition rounded-lg hover:bg-indigo-50 dark:hover:bg-gray-700">
                                
                                <span>Мэдээ</span>
                            </a>
                        </nav>

                    </div>
                </aside>