@extends('frontend.layouts.app')
@section('title', 'منصة تعلم- دوراتي')

@section('content')
            <!-- Main Content -->
            <main class="flex-grow container mx-auto px-4 lg:px-8 py-8">
                <!-- Breadcrumbs & Heading -->
                <div class="mb-8">
                    <nav class="flex items-center gap-2 text-sm text-slate-500 mb-4">
                        <a class="hover:text-primary transition-colors" href="#">الرئيسية</a>
                        <span class="material-symbols-outlined text-xs" data-icon="chevron_left">chevron_left</span>
                        <span class="text-slate-900 dark:text-white font-medium">دوراتي</span>
                    </nav>
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                        <div>
                            <h1 class="text-3xl font-black text-slate-900 dark:text-white mb-2">دوراتي التعليمية</h1>
                            <p class="text-slate-600 dark:text-slate-400">تابع تقدمك التعليمي واستكمل رحلة تعلمك من حيث
                                توقفت.</p>
                        </div>
                        <div class="flex bg-slate-100 dark:bg-slate-800 p-1 rounded-xl">
                            <button
                                class="px-6 py-2 rounded-lg bg-white dark:bg-slate-700 shadow-sm text-sm font-bold text-primary">الكل</button>
                            <button
                                class="px-6 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-primary">قيد
                                التعلم</button>
                            <button
                                class="px-6 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-primary">مكتملة</button>
                        </div>
                    </div>
                </div>
                <!-- Course Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <!-- Course Card 1 -->
                    <div
                        class="group bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="relative aspect-video overflow-hidden">
                            <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                data-alt="UI UX design interface on a laptop screen"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAgOqvCX5xw-Cjm1ULJWfxiSaVcT1M5c1_bQy-Z7qUhBdhPiSTG_BOa8iJ9M9PeUGMeTJyR-LcjMJcLRnLrOhicpm03KsuNBe1f5fxeaj7-q_yk7SXjWET7H5dJvXNDfkDwKsQUdY3Yw9Zq0RwWyT9RCkm_3jokJsJ3zOOXuyab_23L6WQYrk5995_ftM2xV7NBlage7JEuGQCZp8TMH3wCg835Jo0VrFrBaI0JGgwTmDET1U-3LiZ6ucv7EY8VzaoDJPI2kE0Xe8w" />
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="material-symbols-outlined text-white text-4xl"
                                    data-icon="play_circle">play_circle</span>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center gap-2 mb-3">
                                <span
                                    class="bg-primary/10 text-primary text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">تصميم</span>
                                <span class="text-slate-400 text-xs flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm" data-icon="schedule">schedule</span> 12
                                    ساعة
                                </span>
                            </div>
                            <h3
                                class="text-lg font-bold text-slate-900 dark:text-white mb-1 group-hover:text-primary transition-colors line-clamp-1">
                                أساسيات تصميم واجهة المستخدم</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-4">بواسطة: أحمد علي</p>
                            <div class="space-y-2 mb-6">
                                <div class="flex justify-between items-center text-xs font-bold">
                                    <span class="text-primary">65% مكتمل</span>
                                    <span class="text-slate-400">باقي 4 دروس</span>
                                </div>
                                <div class="h-2 w-full bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                                    <div class="h-full bg-primary rounded-full transition-all duration-1000"
                                        style="width: 65%"></div>
                                </div>
                            </div>
                            <button
                                class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-3 rounded-lg flex items-center justify-center gap-2 transition-colors">
                                <span>متابعة التعلم</span>
                                <span class="material-symbols-outlined text-sm" data-icon="arrow_back">arrow_back</span>
                            </button>
                        </div>
                    </div>
                    <!-- Course Card 2 -->
                    <div
                        class="group bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="relative aspect-video overflow-hidden">
                            <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                data-alt="Modern web development environment with code editor"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDzOeXuIUKMKldHYSXi3hbeZ0PBr40MWA73vP3VLNOdAyeykrxU0tDzTMuuJELi43naYjBf3wYGo6vPY6qBTjb1JHn9OHn9oyg9PzbqRGPoxnr8NVMAbKbUPSRr00W4UBEKLSBz3kutD4qk92iYfLxPBkYfnxqvT_XRLl-wHXyYwGgwMy3J97IdjS13UjWXtxagpliCggpvFiB2957W04nEtfkT3WANydq-M6MzfFDOWqGisdpYqFO11u57kc8rwm91adG2_R4L-rg" />
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="material-symbols-outlined text-white text-4xl"
                                    data-icon="play_circle">play_circle</span>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center gap-2 mb-3">
                                <span
                                    class="bg-primary/10 text-primary text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">تطوير</span>
                                <span class="text-slate-400 text-xs flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm" data-icon="schedule">schedule</span>
                                    45 ساعة
                                </span>
                            </div>
                            <h3
                                class="text-lg font-bold text-slate-900 dark:text-white mb-1 group-hover:text-primary transition-colors line-clamp-1">
                                تطوير الويب الشامل 2024</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-4">بواسطة: سارة محمد</p>
                            <div class="space-y-2 mb-6">
                                <div class="flex justify-between items-center text-xs font-bold">
                                    <span class="text-primary">30% مكتمل</span>
                                    <span class="text-slate-400">باقي 22 درس</span>
                                </div>
                                <div class="h-2 w-full bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                                    <div class="h-full bg-primary rounded-full transition-all duration-1000"
                                        style="width: 30%"></div>
                                </div>
                            </div>
                            <button
                                class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-3 rounded-lg flex items-center justify-center gap-2 transition-colors">
                                <span>متابعة التعلم</span>
                                <span class="material-symbols-outlined text-sm" data-icon="arrow_back">arrow_back</span>
                            </button>
                        </div>
                    </div>
                    <!-- Course Card 3 -->
                    <div
                        class="group bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="relative aspect-video overflow-hidden">
                            <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                data-alt="Graphic design tools and colorful artwork"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDGLbqY6FHG9ecni3fE5bSl-QrlihedIcgJ8ENeHLRlxaxpor569dTz3TQnXejoyRnbcrDyEUQrf6dfNMRBwNe4cVAvM6H9ALy8LJTeilqZs0x-2LYmK8x3QxDmfrME8hjKfVnX8VMHip_Bopxi3DtD8q6gOUSllcb-TEC0y_XCyQZjnD3t7NKGVrOq2UJ19f6JA5KzuVXsrF7C6i5vPnSezIPdbz8YJ1OTDjnCDrKfH-6dJrVrCUJpyF5H63Umaugb7h2hwJAUMhQ" />
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="material-symbols-outlined text-white text-4xl"
                                    data-icon="play_circle">play_circle</span>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center gap-2 mb-3">
                                <span
                                    class="bg-primary/10 text-primary text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">فن</span>
                                <span class="text-slate-400 text-xs flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm" data-icon="schedule">schedule</span> 8
                                    ساعات
                                </span>
                            </div>
                            <h3
                                class="text-lg font-bold text-slate-900 dark:text-white mb-1 group-hover:text-primary transition-colors line-clamp-1">
                                مبادئ الجرافيك ديزاين</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-4">بواسطة: خالد محمود</p>
                            <div class="space-y-2 mb-6">
                                <div class="flex justify-between items-center text-xs font-bold">
                                    <span class="text-primary">90% مكتمل</span>
                                    <span class="text-slate-400">باقي درس واحد</span>
                                </div>
                                <div class="h-2 w-full bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                                    <div class="h-full bg-primary rounded-full transition-all duration-1000"
                                        style="width: 90%"></div>
                                </div>
                            </div>
                            <button
                                class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-3 rounded-lg flex items-center justify-center gap-2 transition-colors">
                                <span>متابعة التعلم</span>
                                <span class="material-symbols-outlined text-sm" data-icon="arrow_back">arrow_back</span>
                            </button>
                        </div>
                    </div>
                    <!-- Course Card 4 -->
                    <div
                        class="group bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="relative aspect-video overflow-hidden">
                            <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                data-alt="Data analysis charts and business intelligence dashboard"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCLO_VxEbyEPKcPjp1KwxOWlrRI4mvWqLtJjDg607KACcXTW6xb9m97dDHXbMj3xqE9KItVuyTWNBHc9thlK3MWBN3TIRPkmdTDPD1TZ_JHTjhDn-KaQfbQsJJ86w36KG0r-TZFvo-eG2AKJlJjnarrNGkOyWIvZQEE8PH-6MkpecGqZe5NWAS6V4Ii7px44tICtT-09IKNCpi9tb4WU06DN7dV_kiUEjhPQd_j_LcGrwwnFVk0i6B5jlrGYoROoF5XB_5stsUhj1g" />
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="material-symbols-outlined text-white text-4xl"
                                    data-icon="play_circle">play_circle</span>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center gap-2 mb-3">
                                <span
                                    class="bg-primary/10 text-primary text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">بيانات</span>
                                <span class="text-slate-400 text-xs flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm" data-icon="schedule">schedule</span>
                                    15 ساعة
                                </span>
                            </div>
                            <h3
                                class="text-lg font-bold text-slate-900 dark:text-white mb-1 group-hover:text-primary transition-colors line-clamp-1">
                                علم البيانات للمبتدئين</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-4">بواسطة: ليلى حسن</p>
                            <div class="space-y-2 mb-6">
                                <div class="flex justify-between items-center text-xs font-bold">
                                    <span class="text-primary">12% مكتمل</span>
                                    <span class="text-slate-400">باقي 18 درس</span>
                                </div>
                                <div class="h-2 w-full bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                                    <div class="h-full bg-primary rounded-full transition-all duration-1000"
                                        style="width: 12%"></div>
                                </div>
                            </div>
                            <button
                                class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-3 rounded-lg flex items-center justify-center gap-2 transition-colors">
                                <span>متابعة التعلم</span>
                                <span class="material-symbols-outlined text-sm" data-icon="arrow_back">arrow_back</span>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- More Section CTA -->
                <div
                    class="mt-12 p-8 rounded-2xl bg-primary/5 border border-primary/10 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="text-center md:text-right">
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-2">هل تريد تعلم مهارة جديدة؟</h2>
                        <p class="text-slate-600 dark:text-slate-400">استكشف مكتبتنا الضخمة التي تضم أكثر من 500 دورة
                            تدريبية احترافية.</p>
                    </div>
                    <a class="px-8 py-3 bg-white dark:bg-slate-800 text-primary border border-primary/20 font-bold rounded-xl hover:bg-primary hover:text-white transition-all shadow-sm"
                        href="#">
                        تصفح كل الدورات
                    </a>
                </div>
            </main>
@endsection
