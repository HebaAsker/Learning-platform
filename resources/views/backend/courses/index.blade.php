@extends('backend.layouts.app')

@section('title', 'منصة تعلم-عرض جميع دوراتك التدريبية')

@section('content')
    <!-- Filters Section -->
    <div class="bg-white dark:bg-slate-900 p-6 border border-slate-200 dark:border-slate-800 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">

            <!-- Title -->
            <div class="md:col-span-5">
                <h2 class="text-2xl lg:text-3xl font-black text-slate-900 dark:text-white">
                    إدارة الكورسات
                </h2>
                <div class="w-12 h-1 bg-primary mt-2 rounded-full"></div>
                <p class="text-slate-500 mt-2 text-sm">
                    عرض وإدارة جميع الدورات التدريبية المتاحة في المنصة
                </p>
            </div>

            <!-- Category -->
            <div class="md:col-span-2">
                <select
                    class="w-full px-4 py-2.5 bg-slate-100 dark:bg-slate-800 rounded-lg focus:ring-2 focus:ring-primary/50 text-sm">
                    <option value="">التصنيف (الكل)</option>
                    <option value="web">تطوير الويب</option>
                    <option value="design">التصميم</option>
                    <option value="marketing">تسويق</option>
                </select>
            </div>

            <!-- Status -->
            <div class="md:col-span-2">
                <select
                    class="w-full px-4 py-2.5 bg-slate-100 dark:bg-slate-800 rounded-lg focus:ring-2 focus:ring-primary/50 text-sm">
                    <option value="">الحالة</option>
                    <option value="published">منشور</option>
                    <option value="suspended">معلق</option>
                    <option value="draft">مسودة</option>
                </select>
            </div>

            <!-- Filter Button -->
            <div class="md:col-span-1">
                <button
                    class="w-full h-full flex items-center justify-center bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-lg text-slate-600 transition">
                    <span class="material-symbols-outlined">filter_list</span>
                </button>
            </div>

        </div>
    </div>

    <!-- Data Table -->
    <div
        class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm rounded-xl">

        <div class="overflow-x-auto">
            <table class="w-full text-right text-sm">

                <!-- Table Head -->
                <thead
                    class="bg-slate-50 dark:bg-slate-800/50 text-slate-600 dark:text-slate-400 text-xs font-bold uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">الكورس</th>
                        <th class="px-4 py-3">التصنيف</th>
                        <th class="px-4 py-3">الطلاب</th>
                        <th class="px-4 py-3">السعر</th>
                        <th class="px-4 py-3 text-center">الحالة</th>
                        <th class="px-4 py-3 text-left">الإجراءات</th>
                    </tr>
                </thead>

                <!-- Table Body -->
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">

                    @forelse ($courses as $course)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">

                            <!-- Course -->
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="size-12 rounded-lg bg-cover bg-center shadow-sm"
                                        style="background-image: url('{{ $course->image ? Storage::url($course->image) : asset('images/default-course.png') }}')">
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 dark:text-white">
                                            {{ $course->name }}
                                        </div>
                                        <div class="text-xs text-slate-500 mt-1">
                                            {{ $course->updated_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Category -->
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-400">
                                تطوير الويب
                            </td>

                            <!-- Students Count -->
                            <td class="px-4 py-3 font-mono text-slate-600 dark:text-slate-400">
                                {{ $course->enrollments->count() }}
                            </td>

                            <!-- Price -->
                            <td class="px-4 py-3">
                                <span class="font-bold text-primary">
                                    {{ round($course->price) }}$
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="px-4 py-3 text-center">
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $course->status_color }}">
                                    <span class="size-1.5 rounded-full bg-current"></span>
                                    {{ $course->status_label }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-start gap-2">

                                    <a href="{{ route('courses.edit', $course->id) }}"
                                        class="p-1.5 text-slate-400 hover:text-slate-900 dark:hover:text-white transition">
                                        <span class="material-symbols-outlined text-xl">edit</span>
                                    </a>

                                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-red-500 transition">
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

                                    <a href="{{ route('courses.create') }}"
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-primary/90 transition">
                                        <span class="material-symbols-outlined text-sm">add</span>
                                        إضافة كورس جديد
                                    </a>

                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($courses->count())
            <div
                class="bg-slate-50 dark:bg-slate-800/30 px-6 py-4 flex items-center justify-between border-t border-slate-100 dark:border-slate-800">

                <div class="text-sm text-slate-500">
                    إظهار {{ $courses->firstItem() }} إلى {{ $courses->lastItem() }} من {{ $courses->total() }} كورس
                </div>

                <div>
                    {{ $courses->links() }}
                </div>

            </div>
        @endif

    </div>
@endsection
