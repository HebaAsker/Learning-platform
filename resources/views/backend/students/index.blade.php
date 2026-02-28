@extends('backend.layouts.app')

@section('title', 'منصة تعلم-عرض الطلاب')

@section('content')
    <!-- Filters Section -->
    <div class="bg-white dark:bg-slate-900 p-6  border border-slate-200 dark:border-slate-800 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">

            <!-- Title -->
            <div class="md:col-span-5 flex flex-col justify-center">
                <h2 class="text-2xl lg:text-3xl font-black text-slate-900 dark:text-white">
                    إدارة الطلاب
                </h2>
                <div class="w-12 h-1 bg-primary mt-2 rounded-full"></div>
                <p class="text-slate-500 mt-2 text-sm">
                    عرض وإدارة جميع الطلاب المشتركين في الكورسات
                </p>
            </div>

            <!-- Status -->
            <div class="md:col-span-2">
                <select
                    class="w-full px-4 py-2.5 bg-background-light dark:bg-slate-800 border-none rounded-lg focus:ring-2 focus:ring-primary/50 text-sm appearance-none">
                    <option value="">الحالة</option>
                    <option value="subscribe">مشترك</option>
                    <option value="suspended">متوقف</option>
                </select>
            </div>

            <!-- Filter Button -->
            <div class="md:col-span-1">
                <button
                    class="w-full h-full flex items-center justify-center bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-lg text-slate-600 transition-colors">
                    <span class="material-symbols-outlined">filter_list</span>
                </button>
            </div>

        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white dark:bg-slate-900  border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm">

        <div class="overflow-x-auto">
            <table class="w-full text-right border-collapse">

                <!-- Table Head -->
                <thead>
                    <tr
                        class="bg-slate-50 dark:bg-slate-800/50 text-slate-600 dark:text-slate-400 text-xs font-bold uppercase tracking-wider">
                        <th class="px-6 py-4">اسم الطالب</th>
                        <th class="px-6 py-4">العنوان</th>
                        <th class="px-6 py-4">رقم الهاتف</th>
                        <th class="px-6 py-4 text-center">الحالة</th>
                        <th class="px-6 py-4 text-left">الإجراءات</th>
                    </tr>
                </thead>

                <!-- Table Body -->
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">

                    <!-- Row -->
                    @foreach ($students as $student)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div>
                                        <div class="text-sm font-bold text-slate-900 dark:text-white">
                                            {{ $student->name }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-mono text-slate-600 dark:text-slate-400">
                                {{ $student->address }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-primary">{{ $student->phone }}</span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">
                                    <span class="size-1.5 rounded-full bg-green-600"></span>
                                    {{ $student->status }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">

                                    <a href="{{ route('students.show', $student->id) }}"
                                        class="flex items-center gap-1 p-1.5 text-slate-400 hover:text-blue-500 transition-colors">

                                        <span class="material-symbols-outlined text-xl">visibility</span>
                                        <span>عرض البيانات</span>

                                    </a>

                                </div>
                            </td>
                        </tr>
                    @endforeach

                </tbody>

            </table>
        </div>

        <!-- Pagination -->
        
<div
    class="bg-slate-50 dark:bg-slate-800/30 px-6 py-4 flex items-center justify-between border-t border-slate-100 dark:border-slate-800">

    <!-- Info -->
    <div class="text-sm text-slate-500">
        إظهار {{ $students->firstItem() }} إلى {{ $students->lastItem() }} من {{ $students->total() }} طالب
    </div>

    <!-- Laravel Pagination -->
    <div class="flex gap-1">
        {{ $students->onEachSide(1)->links() }}
    </div>

</div>

    </div>
@endsection
