                <aside class="lg:col-span-3">
                    <div class="overflow-hidden bg-white border shadow-sm rounded-3xl border-slate-200">
                        <div class="px-5 py-4 border-b bg-slate-50 border-slate-100">
                            <h3 class="text-sm font-semibold tracking-wide uppercase text-slate-500">
                                Цэс
                            </h3>
                        </div>

                        <div class="p-4 space-y-2">
                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center px-4 py-3 text-sm font-medium transition rounded-2xl text-slate-700 hover:bg-slate-50 hover:text-slate-900">
                                Профайл
                            </a>

                            <a href="{{ route('teacher.programs.index') }}"
                               class="flex items-center px-4 py-3 text-sm font-medium transition rounded-2xl text-slate-700 hover:bg-slate-50 hover:text-slate-900">
                                Хөтөлбөрүүд
                            </a>

                            <a href="{{ route('department-menus.index') }}"
                               class="flex items-center px-4 py-3 text-sm font-medium transition rounded-2xl text-slate-700 hover:bg-slate-50 hover:text-slate-900">
                                Тэнхимийн цэс
                            </a>
                            <a href="{{ route('teacher.news.index') }}"
                                class="flex items-center px-4 py-3 text-sm font-medium transition rounded-2xl text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}
                                ">
                                <span>Мэдээ</span>
                            </a>    
                        </div>
                    </div>
                </aside>