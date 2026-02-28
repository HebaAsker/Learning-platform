@extends('frontend.layouts.app')
@section('title', 'منصة تعلم- تفاصيل الدورة')

@section('content')
    <main class="max-w-7xl mx-auto px-4 py-6">
        <!-- Breadcrumbs -->
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm text-slate-500 mb-8">
            <a class="hover:text-primary" href="#">الرئيسية</a>
            <span class="material-symbols-outlined text-xs">chevron_left</span>
            <a class="hover:text-primary" href="#">الدورات</a>
            <span class="material-symbols-outlined text-xs">chevron_left</span>
            <span class="text-slate-900 dark:text-slate-100 font-medium">{{ $course->name }}</span>
        </nav>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content Area -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Hero Content -->
                <section class="space-y-6">
                    <h1 class="text-4xl md:text-5xl font-extrabold leading-tight text-slate-900 dark:text-white">
                        {{ $course->name }}
                    </h1>
                    <p class="text-lg text-slate-600 dark:text-slate-400 leading-relaxed">
                        {{ $course->description }}
                    </p>
                    <div class="flex flex-wrap items-center gap-6 text-sm">
                        <div class="flex items-center gap-1 text-yellow-500 font-bold">
                            <span class="material-symbols-outlined fill-1">star</span>
                            <span>4.8</span>
                            <span class="text-slate-400 font-normal">(250 تقييم)</span>
                        </div>
                        <div class="flex items-center gap-2 text-slate-600 dark:text-slate-400">
                            <span class="material-symbols-outlined text-primary">group</span>
                            <span>{{ $course->enrollments->count() }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-slate-600 dark:text-slate-400">
                            <span class="material-symbols-outlined text-primary">person</span>
                            <span>بواسطة: <span class="font-bold text-slate-900 dark:text-white">أحمد محمد</span></span>
                        </div>
                    </div>
                    <div class="aspect-video w-full rounded-xl overflow-hidden bg-slate-200 relative group">
                        <img class="w-full h-full object-cover" data-alt="UI Design workspace with Figma on screen"
                            src="{{ Storage::url($course->image) }}" />
                        <div
                            class="absolute inset-0 bg-black/40 flex items-center justify-center group-hover:bg-black/30 transition-all cursor-pointer">
                            <div
                                class="w-20 h-20 bg-white rounded-full flex items-center justify-center text-primary shadow-xl">
                                <span class="material-symbols-outlined text-5xl">play_arrow</span>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- What you will learn -->
                <section
                    class="p-8 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800">
                    <h3 class="text-2xl font-bold mb-6">ماذا ستتعلم في هذه الدورة؟</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-primary">check_circle</span>
                            <p class="text-slate-600 dark:text-slate-400">إتقان أدوات التصميم الحديثة Figma و Sketch</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-primary">check_circle</span>
                            <p class="text-slate-600 dark:text-slate-400">فهم مبادئ الألوان والخطوط والفراغات</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-primary">check_circle</span>
                            <p class="text-slate-600 dark:text-slate-400">تصميم النماذج التفاعلية (Prototyping)</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-primary">check_circle</span>
                            <p class="text-slate-600 dark:text-slate-400">بناء نظام تصميم (Design System) متكامل</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-primary">check_circle</span>
                            <p class="text-slate-600 dark:text-slate-400">أساسيات تجربة المستخدم UX Research</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-primary">check_circle</span>
                            <p class="text-slate-600 dark:text-slate-400">تجهيز ملفات التصميم للمبرمجين</p>
                        </div>
                    </div>
                </section>
                <!-- Course Content -->
                <section class="space-y-4">
                    <h3 class="text-2xl font-bold">محتوى الدورة</h3>
                    <div class="flex justify-between items-center text-sm text-slate-500 mb-2">
                        <span>4 أقسام • 45 درس • 20 ساعة إجمالية</span>
                        <button class="text-primary font-bold">توسيع الكل</button>
                    </div>
                    <div class="space-y-3">
                        <!-- Module 1 -->
                        <div class="border border-slate-200 dark:border-slate-800 rounded-lg overflow-hidden">
                            <button
                                class="w-full flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/50 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined">expand_more</span>
                                    <span class="font-bold">المقدمة وأساسيات واجهة المستخدم</span>
                                </div>
                                <span class="text-sm text-slate-500">5 دروس • 45 دقيقة</span>
                            </button>
                            <div
                                class="p-0 border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-background-dark">
                                <div
                                    class="flex items-center justify-between p-4 border-b border-slate-100 dark:border-slate-800/50">
                                    <div class="flex items-center gap-3">
                                        <span class="material-symbols-outlined text-slate-400">play_circle</span>
                                        <span class="text-sm">مقدمة عن الدورة وماذا تتوقع</span>
                                    </div>
                                    <span class="text-xs text-slate-400">05:20</span>
                                </div>
                                <div class="flex items-center justify-between p-4">
                                    <div class="flex items-center gap-3 text-primary">
                                        <span class="material-symbols-outlined">play_circle</span>
                                        <span class="text-sm font-medium">ما هو تصميم UI وما الفرق بينه وبين UX؟</span>
                                    </div>
                                    <span class="text-xs text-slate-400">12:45</span>
                                </div>
                            </div>
                        </div>
                        <!-- Module 2 -->
                        <div class="border border-slate-200 dark:border-slate-800 rounded-lg overflow-hidden">
                            <button
                                class="w-full flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/50">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined rotate-180">expand_less</span>
                                    <span class="font-bold">أساسيات فيجما (Figma) من الصفر</span>
                                </div>
                                <span class="text-sm text-slate-500">12 درس • 4 ساعات</span>
                            </button>
                        </div>
                    </div>
                </section>
                <!-- Instructor -->
                <section
                    class="p-8 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800">
                    <h3 class="text-2xl font-bold mb-6">المحاضر</h3>
                    <div class="flex flex-col md:flex-row gap-6 items-start">
                        <div class="w-24 h-24 rounded-full bg-slate-200 overflow-hidden shrink-0">
                            <img class="w-full h-full object-cover"
                                data-alt="Professional portrait of male instructor"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAAwGhEuqD4L3MvpHpLJV5gEKApzWdJE0IjGQovxXNGE-fcy4QA1yRFxwyW0TvH3WPlcQlaNxnflicnU4hKVYbNGgedSv0ey_gOMm_FA9O1CY5O_Cz_cSQfGHnIotruxxHBjOSu9skt-euBL1yyL5eQoirXeqpAbBe9_uLJ9xhSHpV5vnPgd1VhNRBTrfDZCyhN1nE1-qAUrkEDG2oKkyEV9U4-grrSVKwMMQJYsvbs88uKTBpihfTH67SilhgcRZBPYZPDxCnLAA8" />
                        </div>
                        <div class="space-y-3">
                            <div>
                                <h4 class="text-xl font-bold">أحمد محمد</h4>
                                <p class="text-sm text-primary font-medium">خبير تصميم واجهات مستخدم (UI/UX Expert)</p>
                            </div>
                            <div class="flex gap-4 text-sm text-slate-500">
                                <div class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-xs">star</span>
                                    <span>4.9 تقييم المحاضر</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-xs">school</span>
                                    <span>25,000 طالب</span>
                                </div>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                                خبرة تزيد عن 10 سنوات في مجال تصميم المنتجات الرقمية. عملت مع شركات عالمية وناشئة في
                                تطوير تجارب المستخدم لمنتجاتهم. شغفي هو نقل المعرفة وتأهيل الجيل القادم من المصممين.
                            </p>
                        </div>
                    </div>
                </section>
                <!-- Reviews -->
                <section class="space-y-6">
                    <h3 class="text-2xl font-bold">تقييمات الطلاب</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div
                            class="p-6 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 space-y-4">
                            <div class="flex justify-between items-start">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center font-bold text-primary">
                                        س</div>
                                    <div>
                                        <p class="font-bold text-sm">سارة علي</p>
                                        <p class="text-xs text-slate-400">منذ أسبوعين</p>
                                    </div>
                                </div>
                                <div class="flex text-yellow-500">
                                    <span class="material-symbols-outlined text-sm fill-1">star</span>
                                    <span class="material-symbols-outlined text-sm fill-1">star</span>
                                    <span class="material-symbols-outlined text-sm fill-1">star</span>
                                    <span class="material-symbols-outlined text-sm fill-1">star</span>
                                    <span class="material-symbols-outlined text-sm fill-1">star</span>
                                </div>
                            </div>
                            <p class="text-sm text-slate-600 dark:text-slate-400">الدورة شاملة جداً ومفيدة، الشرح مبسط
                                والجانب العملي ممتاز. أنصح بها بشدة لكل شخص يريد الدخول في مجال التصميم.</p>
                        </div>
                        <div
                            class="p-6 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 space-y-4">
                            <div class="flex justify-between items-start">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center font-bold text-primary">
                                        م</div>
                                    <div>
                                        <p class="font-bold text-sm">محمد خالد</p>
                                        <p class="text-xs text-slate-400">منذ شهر</p>
                                    </div>
                                </div>
                                <div class="flex text-yellow-500">
                                    <span class="material-symbols-outlined text-sm fill-1">star</span>
                                    <span class="material-symbols-outlined text-sm fill-1">star</span>
                                    <span class="material-symbols-outlined text-sm fill-1">star</span>
                                    <span class="material-symbols-outlined text-sm fill-1">star</span>
                                    <span class="material-symbols-outlined text-sm fill-1">star</span>
                                </div>
                            </div>
                            <p class="text-sm text-slate-600 dark:text-slate-400">استفدت جداً من تعلم نظام التصميم
                                Design Systems. المحتوى منظم جداً وواضح.</p>
                        </div>
                    </div>
                    <button
                        class="w-full py-3 border border-slate-200 dark:border-slate-800 rounded-lg text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">عرض
                        المزيد من التقييمات</button>
                </section>
            </div>
            <!-- Sidebar Enrollment Card -->
            <div class="lg:col-span-1">
                <div class="sticky top-24 space-y-4">
                    <div
                        class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-xl overflow-hidden">
                        <div class="p-6 space-y-6">
                            <div class="space-y-1">
                                <p class="text-slate-500 text-sm">سعر الدورة</p>
                                <div class="flex items-center gap-3">
                                    <span class="text-4xl font-extrabold text-slate-900 dark:text-white">$199</span>
                                    <span class="text-lg text-slate-400 line-through font-medium">$349</span>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <button
                                    class="w-full bg-primary text-white py-4 rounded-xl font-bold text-lg hover:bg-primary/90 transition-all shadow-lg shadow-primary/20">سجل
                                    الآن</button>
                                <button
                                    class="w-full bg-white dark:bg-slate-800 text-slate-900 dark:text-white border border-slate-200 dark:border-slate-700 py-3 rounded-xl font-bold transition-all">إضافة
                                    إلى السلة</button>
                            </div>
                            <p class="text-center text-xs text-slate-500">ضمان استرداد الأموال لمدة 30 يوماً</p>
                            <div class="space-y-4 pt-6 border-t border-slate-100 dark:border-slate-800">
                                <h5 class="font-bold text-sm">تتضمن هذه الدورة:</h5>
                                <ul class="space-y-3">
                                    <li class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-400">
                                        <span class="material-symbols-outlined text-primary text-xl">schedule</span>
                                        20 ساعة من الفيديوهات
                                    </li>
                                    <li class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-400">
                                        <span class="material-symbols-outlined text-primary text-xl">description</span>
                                        45 درساً تعليمياً
                                    </li>
                                    <li class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-400">
                                        <span
                                            class="material-symbols-outlined text-primary text-xl">all_inclusive</span>
                                        وصول مدى الحياة
                                    </li>
                                    <li class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-400">
                                        <span class="material-symbols-outlined text-primary text-xl">smartphone</span>
                                        الوصول عبر الجوال والحاسوب
                                    </li>
                                    <li class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-400">
                                        <span
                                            class="material-symbols-outlined text-primary text-xl">card_membership</span>
                                        شهادة إتمام معتمدة
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="bg-primary/5 dark:bg-primary/10 p-6 rounded-xl border border-primary/10">
                        <h5 class="font-bold text-slate-900 dark:text-white mb-2">تدريب للفرق؟</h5>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-4 leading-relaxed">احصل على خصم خاص
                            للمجموعات والشركات عند تسجيل 5 طلاب أو أكثر.</p>
                        <a class="text-sm font-bold text-primary flex items-center gap-1" href="#">تواصل معنا
                            <span class="material-symbols-outlined text-sm">arrow_left</span></a>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection