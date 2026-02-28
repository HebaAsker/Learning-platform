@extends('frontend.layouts.app')
@section('title', 'منصة تعلم-عرض جميع الدورات التدريبية')

@section('content')
    <main class="min-h-screen">
        <!-- Hero Search Section -->
        <section class="relative py-12 bg-white dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-800">
            <div class="max-w-4xl mx-auto px-4 text-center">
                <h1 class="text-3xl md:text-4xl font-bold mb-6 text-slate-900 dark:text-white">اكتشف مهاراتك القادمة
                </h1>
                <div class="relative max-w-2xl mx-auto group">
                    <div
                        class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400 group-focus-within:text-primary transition-colors">
                        <span class="material-symbols-outlined">search</span>
                    </div>
                    <input
                        class="w-full h-14 pr-12 pl-32 rounded-xl border-none bg-background-light dark:bg-background-dark focus:ring-2 focus:ring-primary shadow-sm text-lg placeholder:text-slate-400"
                        placeholder="ابحث عن دورات في البرمجة، التصميم، التسويق..." type="text" />
                    <button
                        class="absolute inset-y-2 left-2 px-6 bg-primary text-white font-bold rounded-lg hover:bg-primary/90 transition-all">
                        بحث
                    </button>
                </div>
                <!-- Category Pills -->
                <div class="flex flex-wrap justify-center gap-3 mt-8">
                    <button
                        class="px-5 py-2 rounded-full bg-primary text-white font-medium text-sm transition-all shadow-md shadow-primary/20">الكل</button>
                    <button
                        class="px-5 py-2 rounded-full bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium text-sm transition-all border border-slate-200 dark:border-slate-700">البرمجة</button>
                    <button
                        class="px-5 py-2 rounded-full bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium text-sm transition-all border border-slate-200 dark:border-slate-700">التصميم</button>
                    <button
                        class="px-5 py-2 rounded-full bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium text-sm transition-all border border-slate-200 dark:border-slate-700">التسويق</button>
                    <button
                        class="px-5 py-2 rounded-full bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium text-sm transition-all border border-slate-200 dark:border-slate-700">إدارة
                        الأعمال</button>
                    <button
                        class="px-5 py-2 rounded-full bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium text-sm transition-all border border-slate-200 dark:border-slate-700">الذكاء
                        الاصطناعي</button>
                </div>
            </div>
        </section>
        <!-- Course Grid Section -->
        <section class="max-w-7xl mx-auto px-4 py-12">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-xl font-bold text-slate-800 dark:text-white">الدورات المميزة (24)</h3>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-slate-500">ترتيب حسب:</span>
                    <select class="bg-transparent border-none text-sm font-bold text-primary focus:ring-0 cursor-pointer">
                        <option>الأكثر مبيعاً</option>
                        <option>الأحدث</option>
                        <option>السعر: من الأقل للأعلى</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-6">
                <!-- Course Card 1 -->
                @forelse ($courses as $course)
                    <a href="{{ route('home.show', $course->id) }}"
                        class="group flex flex-col bg-white dark:bg-slate-900 rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800 hover:shadow-xl hover:-translate-y-1 transition-all">
                        <div class="relative aspect-video overflow-hidden">
                            <div class="absolute inset-0 bg-slate-200 animate-pulse" style="display: none;"></div>
                            <img alt="{{ $course->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                data-alt="Laptop with programming code on screen"
                                src="{{ Storage::url($course->image) }}" />
                            <div
                                class="absolute top-3 right-3 px-2 py-1 bg-white/90 dark:bg-slate-800/90 backdrop-blur rounded text-xs font-bold text-primary">
                                الأكثر مبيعاً</div>
                        </div>
                        <div class="p-5 flex flex-col flex-1">
                            <div class="flex items-center gap-2 mb-3">
                                <span
                                    class="text-[10px] px-2 py-0.5 rounded-full bg-primary/10 text-primary font-bold">البرمجة</span>
                            </div>
                            <h4
                                class="text-lg font-bold text-slate-900 dark:text-white mb-2 leading-snug group-hover:text-primary transition-colors">
                                {{ $course->name }}</h4>
                            <div class="flex items-center gap-2 mb-4">
                                <img alt="المعلم" class="w-6 h-6 rounded-full" data-alt="Male instructor avatar"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuClzrKvctu0s2KXAnZGCSeHf0LjgtZuH2ig15h7YvVK6JdLAbivOCQDpgTT_0eZJZ4pGI3USlll0ApFsLPwa_tkrygSiR6RNoKFLCAacIj_Eblo5ZHoq8_LslY_XWoMETD7iR8IQdWGIwibRoRJtV5y0mYi6h61AqZxaLF5_9IAq-zpAACNw-u8DJSp3XY_0BaEwZKWLyHEcyN5ogX5rPm2b3NjEDn5Ik-1sHRbVZ5uRCjvNSzM62vKUMYIz_YaZ89ojdBIO4tSnyE" />
                                <span class="text-sm text-slate-500">د. أحمد محمد</span>
                            </div>
                            <div class="flex items-center gap-1 mb-6">
                                <span class="material-symbols-outlined text-yellow-400 text-lg fill-1">star</span>
                                <span class="text-sm font-bold text-slate-900 dark:text-white">4.9</span>
                                <span class="text-xs text-slate-400">(1,240 تقييم)</span>
                            </div>
                            <div class="mt-auto flex items-center justify-between">
                                <div class="flex flex-col">
                                    <span class="text-xs text-slate-400 line-through">{{ $course->price }}</span>
                                    <span class="text-xl font-bold text-primary">$49.99</span>
                                </div>
                                <button
                                    class="p-2.5 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors flex items-center justify-center">
                                    <span class="material-symbols-outlined">shopping_cart</span>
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
                <!-- More courses can be repeated here -->
            </div>

            <!-- Pagination -->
        @if ($courses->count())
            <div
                class="mt-8 bg-white  px-6 py-4 flex items-center justify-between border-t border-slate-100 ">

                <div class="text-sm text-slate-500">
                    إظهار {{ $courses->firstItem() }} إلى {{ $courses->lastItem() }} من {{ $courses->total() }} كورس
                </div>

                <div>
                    {{ $courses->links() }}
                </div>

            </div>
        @endif
        </section>
    </main>
@endsection
