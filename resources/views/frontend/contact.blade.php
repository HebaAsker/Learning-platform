@extends('frontend.layouts.app')
@section('title', 'منصة تعلم- تواصل معنا')

@section('content')
    <main class="max-w-7xl mx-auto px-4 py-12">
        <!-- Hero Section -->
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-black mb-4 text-slate-900 dark:text-white">تواصل معنا</h2>
            <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">نحن هنا للإجابة على جميع تساؤلاتك
                ومساعدتك في رحلتك التعليمية. لا تتردد في مراسلتنا في أي وقت.</p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-20">
            <!-- Contact Form -->
            <div class="bg-white dark:bg-slate-900 p-8 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800">
                <h3 class="text-2xl font-bold mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">send</span>
                    أرسل لنا رسالة
                </h3>
                <form method="POST" action="{{ route('contact.store') }}" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div class="space-y-2">
                            <label class="text-sm font-semibold">الاسم الكامل</label>
                            <input name="name" value="{{ old('name') }}"
                                class="w-full rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:border-primary focus:ring-primary h-12 px-4"
                                placeholder="مثال: محمد أحمد" type="text" />
                            @error('name')
                                <p class="text-red-500 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-semibold">البريد الإلكتروني</label>
                            <input name="email" value="{{ old('email') }}"
                                class="w-full rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:border-primary focus:ring-primary h-12 px-4"
                                placeholder="example@domain.com" type="email" />
                            @error('email')
                                <p class="text-red-500 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-semibold">الموضوع</label>
                        <input name="subject" value="{{ old('subject') }}"
                            class="w-full rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:border-primary focus:ring-primary h-12 px-4"
                            placeholder="كيف يمكننا مساعدتك؟" type="text" />
                        @error('subject')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-semibold">الرسالة</label>
                        <textarea name="message"
                            class="w-full rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:border-primary focus:ring-primary p-4"
                            placeholder="اكتب استفسارك هنا..." rows="5">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        class="w-full bg-primary text-white font-bold py-4 rounded-lg hover:shadow-lg hover:shadow-primary/30 transition-all flex justify-center items-center gap-2"
                        type="submit">
                        إرسال الرسالة
                        <span class="material-symbols-outlined">arrow_back</span>
                    </button>
                </form>
            </div>
            <!-- Contact Info & Map -->
            <div class="space-y-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-6 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800">
                        <span class="material-symbols-outlined text-primary mb-3 text-3xl">mail</span>
                        <h4 class="font-bold mb-1">البريد الإلكتروني</h4>
                        <p class="text-slate-600 dark:text-slate-400">support@taalum.com</p>
                    </div>
                    <div class="p-6 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800">
                        <span class="material-symbols-outlined text-primary mb-3 text-3xl">phone_in_talk</span>
                        <h4 class="font-bold mb-1">رقم الهاتف</h4>
                        <p class="text-slate-600 dark:text-slate-400" dir="ltr">+966 50 123 4567</p>
                    </div>
                    <div class="p-6 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800">
                        <span class="material-symbols-outlined text-primary mb-3 text-3xl">location_on</span>
                        <h4 class="font-bold mb-1">المقر الرئيسي</h4>
                        <p class="text-slate-600 dark:text-slate-400">حي الملقا، الرياض، السعودية</p>
                    </div>
                    <div class="p-6 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800">
                        <span class="material-symbols-outlined text-primary mb-3 text-3xl">share</span>
                        <h4 class="font-bold mb-1">تابعنا على</h4>
                        <div class="flex gap-3 mt-2">
                            <a class="size-8 rounded bg-slate-100 dark:bg-slate-800 flex items-center justify-center hover:bg-primary hover:text-white transition-colors"
                                href="#">
                                <span class="material-symbols-outlined text-sm">public</span>
                            </a>
                            <a class="size-8 rounded bg-slate-100 dark:bg-slate-800 flex items-center justify-center hover:bg-primary hover:text-white transition-colors"
                                href="#">
                                <span class="material-symbols-outlined text-sm">alternate_email</span>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Map Placeholder -->
                <div
                    class="relative w-full h-[300px] rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800 bg-slate-200 dark:bg-slate-800">
                    <div class="absolute inset-0 bg-slate-300 flex flex-col items-center justify-center gap-4"
                        data-location="Riyadh, Saudi Arabia" style="">
                        <div class="flex flex-col items-center opacity-40">
                            <span class="material-symbols-outlined text-6xl">map</span>
                            <p class="text-sm font-medium">خريطة تفاعلية (سيتم تحميلها قريباً)</p>
                        </div>
                        <div class="bg-primary px-4 py-2 rounded-lg text-white text-sm font-bold">الرياض، السعودية</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- FAQ Section -->
        <section class="max-w-4xl mx-auto py-12">
            <h3 class="text-3xl font-bold text-center mb-10">الأسئلة الشائعة</h3>
            <div class="space-y-4">
                <div
                    class="group border border-slate-200 dark:border-slate-800 rounded-xl p-6 bg-white dark:bg-slate-900 cursor-pointer">
                    <div class="flex justify-between items-center">
                        <h4 class="text-lg font-bold">كيف يمكنني التسجيل في الدورات؟</h4>
                        <span
                            class="material-symbols-outlined text-primary group-hover:rotate-180 transition-transform">expand_more</span>
                    </div>
                    <p class="mt-4 text-slate-600 dark:text-slate-400">يمكنك التسجيل بسهولة عبر اختيار الدورة المناسبة
                        لك والضغط على زر "اشترك الآن" واتباع خطوات الدفع البسيطة.</p>
                </div>
                <div
                    class="group border border-slate-200 dark:border-slate-800 rounded-xl p-6 bg-white dark:bg-slate-900 cursor-pointer">
                    <div class="flex justify-between items-center">
                        <h4 class="text-lg font-bold">هل الشهادات معتمدة؟</h4>
                        <span
                            class="material-symbols-outlined text-primary group-hover:rotate-180 transition-transform">expand_more</span>
                    </div>
                    <p class="mt-4 text-slate-600 dark:text-slate-400">نعم، جميع الشهادات المقدمة من منصتنا معتمدة من
                        قبل الجهات المختصة في مجالات التعليم والتدريب.</p>
                </div>
                <div
                    class="group border border-slate-200 dark:border-slate-800 rounded-xl p-6 bg-white dark:bg-slate-900 cursor-pointer">
                    <div class="flex justify-between items-center">
                        <h4 class="text-lg font-bold">ما هي وسائل الدفع المتاحة؟</h4>
                        <span
                            class="material-symbols-outlined text-primary group-hover:rotate-180 transition-transform">expand_more</span>
                    </div>
                    <p class="mt-4 text-slate-600 dark:text-slate-400">ندعم جميع بطاقات الائتمان (Visa, Mastercard)،
                        ومدى، و Apple Pay لضمان سهولة الدفع.</p>
                </div>
            </div>
        </section>
    </main>
@endsection
