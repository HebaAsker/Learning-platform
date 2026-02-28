@extends('frontend.layouts.app')
@section('title', 'منصة تعلم- من نحن')
@section('content')
            <main class="flex-1">
                <!-- Hero Section -->
                <section class="relative py-16 px-6 md:px-20 overflow-hidden">
                    <div class="absolute inset-0 z-0 opacity-20 dark:opacity-10 bg-gradient-to-br from-primary to-blue-900"
                        data-alt="Abstract blue digital pattern for education background"></div>
                    <div class="relative z-10 max-w-5xl mx-auto flex flex-col items-center text-center gap-6">
                        <span
                            class="px-4 py-1 rounded-full bg-primary/10 text-primary text-sm font-bold uppercase tracking-wider">تعرف
                            علينا</span>
                        <h1 class="text-slate-900 dark:text-slate-100 text-4xl md:text-6xl font-black leading-tight">
                            نحن نصنع مستقبل التعليم العربي
                        </h1>
                        <p class="text-slate-600 dark:text-slate-400 text-lg md:text-xl max-w-2xl leading-relaxed">
                            تمكين المتعلمين العرب من خلال محتوى تعليمي عالي الجودة ومبتكر يواكب العصر، لسد الفجوة المعرفية
                            وبناء جيل قادر على المنافسة عالمياً.
                        </p>
                        <div class="flex gap-4 mt-4">
                            <button
                                class="bg-primary text-white px-8 py-3 rounded-lg font-bold hover:bg-primary/90 transition-all shadow-lg shadow-primary/25">ابدأ
                                رحلتك</button>
                            <a href="{{ route('all.courses') }}"
                                class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 px-8 py-3 rounded-lg font-bold hover:bg-slate-50 dark:hover:bg-slate-700 transition-all">تصفح
                                المسارات</a>
                        </div>
                    </div>
                </section>
                <!-- Vision & Mission -->
                <section class="py-20 px-6 md:px-20 bg-white dark:bg-background-dark/50">
                    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">
                        <div class="order-2 md:order-1">
                            <img class="rounded-2xl shadow-2xl w-full object-cover aspect-video md:aspect-square"
                                data-alt="Students collaborating in a modern office space"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuD5cOCtAw20CQPfG_gJp7O_wIsWooXMXRAjJhGXpYQNlovj58LVJma0oygtct_g_LsgjRc3QCFhi13j1mE8sJpevKqSnudiq7gOSNYe5HO9at-3Elt2BG6Rsx40XlI59j3HzuYk1841OKezqE1m3lCib_76XWbHkdRjxtv5eOk8ER86jyAjsuGY_gYJ08yWv_1rvzNfoks6o4K0RcVhXKEkvwG9PE9ptflfnFMFiBf7OrlaVx18XDaWC_WVHxfcOAFxYw_Be3cM3-4" />
                        </div>
                        <div class="flex flex-col gap-10 order-1 md:order-2">
                            <div class="flex flex-col gap-4">
                                <div class="size-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined text-3xl">visibility</span>
                                </div>
                                <h2 class="text-slate-900 dark:text-slate-100 text-3xl font-bold">رؤيتنا</h2>
                                <p class="text-slate-600 dark:text-slate-400 text-lg leading-relaxed">
                                    أن نصبح المنصة التعليمية الأولى في الوطن العربي التي تجمع بين أصالة اللغة العربية وأحدث
                                    تقنيات التعليم الرقمي، لنكون الوجهة المفضلة لكل متعلم شغوف.
                                </p>
                            </div>
                            <div class="flex flex-col gap-4">
                                <div class="size-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined text-3xl">track_changes</span>
                                </div>
                                <h2 class="text-slate-900 dark:text-slate-100 text-3xl font-bold">أهدافنا</h2>
                                <ul class="space-y-3">
                                    <li class="flex items-start gap-3 text-slate-600 dark:text-slate-400">
                                        <span class="material-symbols-outlined text-primary mt-1">check_circle</span>
                                        <span>تقديم محتوى أكاديمي ومهني معتمد وعالي الجودة.</span>
                                    </li>
                                    <li class="flex items-start gap-3 text-slate-600 dark:text-slate-400">
                                        <span class="material-symbols-outlined text-primary mt-1">check_circle</span>
                                        <span>ربط المتعلمين بأفضل الخبراء والمدربين في مختلف المجالات.</span>
                                    </li>
                                    <li class="flex items-start gap-3 text-slate-600 dark:text-slate-400">
                                        <span class="material-symbols-outlined text-primary mt-1">check_circle</span>
                                        <span>خلق بيئة تعليمية تفاعلية تحفز على الابتكار والتعلم المستمر.</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
@endsection
