@extends('frontend.layouts.app')
@section('title', 'منصة تعلم- الصفحة الرئيسية')
@section('content')
    <section class="relative overflow-hidden pt-16 pb-24 lg:pt-32 lg:pb-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Content -->
                <div class="order-2 lg:order-1 text-right">
                    <h1
                        class="text-4xl md:text-5xl lg:text-6xl font-black leading-tight text-slate-900 dark:text-white mb-6">
                        طور مهاراتك، ابنِ مستقبلك مع <span class="text-primary">منصة تعلم</span>
                    </h1>
                    <p class="text-lg md:text-xl text-slate-600 dark:text-slate-400 mb-10 leading-relaxed max-w-xl">
                        انضم إلى آلاف الطلاب وتعلم من أفضل الخبراء في مجالات التقنية والتصميم والأعمال. محتوى عربي متخصص
                        بجودة عالمية.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-start">
                        <button
                            class="bg-primary text-white text-lg font-bold px-10 py-4 rounded-xl hover:bg-primary/90 shadow-xl shadow-primary/25 transition-all flex items-center justify-center gap-2">
                            <span>ابدأ التعلم الآن</span>
                            <span class="material-symbols-outlined">trending_flat</span>
                        </button>
                        <a href="{{ route('all.courses') }}"
                            class="bg-white dark:bg-slate-800 border-2 border-slate-100 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-lg font-bold px-10 py-4 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all">
                            تصفح الدورات
                    </a>
                    </div>
                    <div class="mt-10 flex items-center gap-4">
                        <div class="flex -space-x-3 space-x-reverse">
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-slate-200 dark:bg-slate-700">
                            </div>
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-slate-300 dark:bg-slate-600">
                            </div>
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-slate-400 dark:bg-slate-500">
                            </div>
                        </div>
                        <p class="text-slate-500 dark:text-slate-400 text-sm">أكثر من <span
                                class="font-bold text-slate-900 dark:text-white">{{ \App\Models\Student::count() }} طالب</span> يثقون بنا</p>
                    </div>
                </div>
                <!-- Image/Illustration -->
                <div class="order-1 lg:order-2">
                    <div class="relative">
                        <div class="absolute -inset-4 bg-primary/10 rounded-full blur-3xl opacity-50"></div>
                        <div
                            class="relative bg-white dark:bg-slate-800 p-4 rounded-3xl shadow-2xl overflow-hidden aspect-[4/3] flex items-center justify-center border border-slate-100 dark:border-slate-700">
                            <div class="w-full h-full bg-slate-100 dark:bg-slate-900 rounded-2xl flex items-center justify-center bg-cover bg-center"
                                data-alt="Modern educational illustration showing online learning concepts"
                                style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAIU0Aaih2OUlnWWiPquD-kq_pbtH3RSZ92PM_5yQWCEDr91havdA8Ygb3He8J_smJFHFmfuuc1IjOeWf-2tqrDwwdCAwj8Q7rXVPjXQS8z0QwBFU24fxAhyOsEuQzIgsDQpZUJP3YN0naLnby6Im6zWicrN_ZPkAVBl77P574ZU8lWqsN_iPK4VtPzRKhgko4iL9uhWH-MvI8Mm2796SvxShBBTUT3moqrKUH2o0MpT3FLu_UHFWx3Dw7umb9QGqlZnQBQR5A78UQ')">
                                <span class="material-symbols-outlined text-primary text-9xl">auto_stories</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Features Section -->
    <section class="py-20 bg-white dark:bg-slate-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div
                    class="p-8 rounded-2xl bg-background-light dark:bg-background-dark border border-slate-200 dark:border-slate-800 hover:border-primary/40 transition-all group">
                    <div
                        class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center text-primary mb-6 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-3xl">public</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">تعلم من أي مكان</h3>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">ادرس في الوقت الذي يناسبك ومن أي جهاز
                        تفضله، المنصة متاحة لك 24/7.</p>
                </div>
                <!-- Feature 2 -->
                <div
                    class="p-8 rounded-2xl bg-background-light dark:bg-background-dark border border-slate-200 dark:border-slate-800 hover:border-primary/40 transition-all group">
                    <div
                        class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center text-primary mb-6 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-3xl">verified</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">شهادات معتمدة</h3>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">احصل على شهادات معترف بها عند إتمامك
                        للكورسات لتعزيز ملفك الشخصي المهني.</p>
                </div>
                <!-- Feature 3 -->
                <div
                    class="p-8 rounded-2xl bg-background-light dark:bg-background-dark border border-slate-200 dark:border-slate-800 hover:border-primary/40 transition-all group">
                    <div
                        class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center text-primary mb-6 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-3xl">smart_display</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">محتوى عالي الجودة</h3>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">دروس فيديو عالية الدقة ومشاريع تطبيقية
                        حقيقية تحت إشراف أفضل الخبراء.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Featured Courses Section -->
    <section class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
                <div class="text-right">
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900 dark:text-white mb-4">الكورسات المميزة
                    </h2>
                    <p class="text-slate-600 dark:text-slate-400 text-lg">اختر دورتك التدريبية القادمة وابدأ رحلة النجاح
                        اليوم</p>
                </div>
                <a class="text-primary font-bold flex items-center gap-2 hover:underline decoration-2 underline-offset-8 transition-all"
                    href="#">
                    <span>عرض كل الكورسات</span>
                    <span class="material-symbols-outlined">chevron_left</span>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Course Card 1 -->
                @forelse ($courses as $course)
                    <a href="{{ route('home.show', $course->id) }}"
                        class="bg-white dark:bg-slate-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all border border-slate-100 dark:border-slate-700 flex flex-col group">
                        <div class="relative aspect-video bg-slate-100 dark:bg-slate-900 bg-cover bg-center overflow-hidden"
                            data-alt="UI UX design course preview image"
                            style="background-image: url('{{ Storage::url($course->image) }}')">
                            <div class="absolute inset-0 bg-primary/20 group-hover:bg-transparent transition-colors"></div>
                            <div
                                class="absolute top-4 right-4 bg-primary/90 text-white text-xs font-bold px-3 py-1 rounded-full">
                                الأكثر مبيعاً</div>
                        </div>
                        <div class="p-6 flex flex-col flex-1">
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-primary text-sm font-bold bg-primary/5 px-3 py-1 rounded-md">تصميم</span>
                                <div class="flex items-center gap-1 text-yellow-500">
                                    <span class="material-symbols-outlined text-sm">star</span>
                                    <span class="text-sm font-bold text-slate-700 dark:text-slate-300">4.8</span>
                                </div>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2 leading-tight">
                                {{ $course->name }}</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 line-clamp-2">
                                {{ $course->description }}</p>
                            <div
                                class="mt-auto pt-6 border-t border-slate-100 dark:border-slate-700 flex justify-between items-center">
                                <span class="text-2xl font-black text-primary">{{ $course->price }}</span>
                                <button
                                    class="bg-slate-900 dark:bg-white dark:text-slate-900 text-white p-2.5 rounded-lg hover:scale-105 transition-transform flex items-center justify-center">
                                    <span class="material-symbols-outlined">add_shopping_cart</span>
                                </button>
                            </div>
                        </div>
                    </a>
                @empty

                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center space-y-4">

                                <div
                                    class="w-20 h-20 flex items-center justify-center rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400">
                                    <span class="material-symbols-outlined text-4xl">auto_stories</span>
                                </div>

                                <div>
                                    <p class="text-lg font-bold text-slate-700 dark:text-slate-300">
                                        لا توجد كورسات حالياً
                                    </p>
                                </div>

                            </div>
                        </td>
                    </tr>
                @endforelse
            </div>
        </div>
    </section>
@endsection
