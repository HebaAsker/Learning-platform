@extends('backend.layouts.app')

@section('title', 'منصة تعلم-لوحة تحكم المحاضر')

@section('content')
    <div class="p-8 space-y-8">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600">
                        <span class="material-symbols-outlined">groups</span>
                    </div>
                </div>
                <h3 class="text-slate-500 text-sm font-medium mb-1">إجمالي الطلاب</h3>
                <p class="text-2xl font-bold">{{ \App\Models\Student::count() }}</p>
            </div>
            <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center text-purple-600">
                        <span class="material-symbols-outlined">auto_stories</span>
                    </div>
                </div>
                <h3 class="text-slate-500 text-sm font-medium mb-1">إجمالي الكورسات</h3>
                <p class="text-2xl font-bold">{{ \App\Models\Course::count() }}</p>
            </div>
            <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600">
                        <span class="material-symbols-outlined">payments</span>
                    </div>
                </div>
                <h3 class="text-slate-500 text-sm font-medium mb-1">إجمالي الأرباح</h3>
                <p class="text-2xl font-bold">٤٥,٠٠٠ ر.س</p>
            </div>
        </div>
        <!-- Chart & Trends -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div
                class="lg:col-span-2 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-bold">نمو المنصة الشهري</h2>
                    <select
                        class="bg-slate-50 dark:bg-slate-800 border-none rounded-lg text-xs font-medium focus:ring-1 focus:ring-primary pr-8">
                        <option>آخر ٦ أشهر</option>
                        <option>آخر سنة</option>
                    </select>
                </div>
                <div class="h-64 flex items-end gap-2 px-2">
                    <!-- Custom CSS Bar Graph Visualization -->
                    <div
                        class="flex-1 bg-primary/10 rounded-t-lg h-[40%] relative group transition-all hover:bg-primary/20">
                        <div
                            class="absolute -top-8 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[10px] py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                            ١,٢٠٠</div>
                    </div>
                    <div
                        class="flex-1 bg-primary/10 rounded-t-lg h-[60%] relative group transition-all hover:bg-primary/20">
                        <div
                            class="absolute -top-8 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[10px] py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                            ١,٨٥٠</div>
                    </div>
                    <div
                        class="flex-1 bg-primary/10 rounded-t-lg h-[55%] relative group transition-all hover:bg-primary/20">
                        <div
                            class="absolute -top-8 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[10px] py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                            ١,٦٠٠</div>
                    </div>
                    <div
                        class="flex-1 bg-primary/10 rounded-t-lg h-[80%] relative group transition-all hover:bg-primary/20">
                        <div
                            class="absolute -top-8 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[10px] py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                            ٢,٤٠٠</div>
                    </div>
                    <div
                        class="flex-1 bg-primary/10 rounded-t-lg h-[75%] relative group transition-all hover:bg-primary/20">
                        <div
                            class="absolute -top-8 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[10px] py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                            ٢,١٠٠</div>
                    </div>
                    <div class="flex-1 bg-primary rounded-t-lg h-[95%] relative group transition-all hover:bg-primary/80">
                        <div
                            class="absolute -top-8 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[10px] py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                            ٣,٢٠٠</div>
                    </div>
                </div>
                <div class="flex justify-between mt-4 text-xs text-slate-400 font-bold px-2">
                    <span>يناير</span>
                    <span>فبراير</span>
                    <span>مارس</span>
                    <span>أبريل</span>
                    <span>مايو</span>
                    <span>يونيو</span>
                </div>
            </div>
            <div
                class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm flex flex-col">
                <h2 class="text-lg font-bold mb-6">توزيع الطلاب حسب المستوى</h2>
                <div class="flex-1 flex flex-col justify-center space-y-4">
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span>مبتدئ</span>
                            <span class="font-bold">٤٥%</span>
                        </div>
                        <div class="w-full bg-slate-100 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                            <div class="bg-primary h-full w-[45%] rounded-full"></div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span>متوسط</span>
                            <span class="font-bold">٣٥%</span>
                        </div>
                        <div class="w-full bg-slate-100 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                            <div class="bg-emerald-500 h-full w-[35%] rounded-full"></div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span>متقدم</span>
                            <span class="font-bold">٢٠%</span>
                        </div>
                        <div class="w-full bg-slate-100 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                            <div class="bg-amber-500 h-full w-[20%] rounded-full"></div>
                        </div>
                    </div>
                </div>
                <button class="mt-6 text-primary font-bold text-sm flex items-center justify-center gap-2 hover:underline">
                    عرض التقرير المفصل
                    <span class="material-symbols-outlined text-sm">arrow_left</span>
                </button>
            </div>
        </div>
        <!-- Recent Courses Table -->
        <div
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <h2 class="text-lg font-bold">أحدث الكورسات المضافة</h2>

            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-800/50 text-slate-500 text-sm uppercase">
                            <th class="px-6 py-4 font-bold">اسم الكورس</th>
                            <th class="px-6 py-4 font-bold">السعر</th>
                            <th class="px-6 py-4 font-bold">الحالة</th>
                            <th class="px-6 py-4 font-bold text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">

                        @forelse ($courses as $course)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="size-12 rounded-lg bg-cover bg-center shadow-sm"
                                            style="background-image: url('{{ $course->image ? Storage::url($course->image) : asset('images/default-course.png') }}')">
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-slate-900 dark:text-white">
                                                {{ $course->name }}
                                            </div>
                                            <div class="text-xs text-slate-500 mt-0.5">
                                                {{ $course->updated_at->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-bold text-primary">{{ round($course->price) }}$</span>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $course->status_color }}">
                                        <span class="size-1.5 rounded-full bg-current"></span>
                                        {{ $course->status_label }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">

                                        <a href="{{ route('courses.edit', $course->id) }}"
                                            class="p-1.5 text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
                                            <span class="material-symbols-outlined text-xl">edit</span>
                                        </a>

                                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="p-1.5 text-slate-400 hover:text-red-500 transition-colors">
                                                <span class="material-symbols-outlined text-xl">delete</span>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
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
                                        <p class="text-sm text-slate-500 mt-1">
                                            برجاء إضافة كورس جديد لعرضه هنا
                                        </p>
                                    </div>

                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
