@extends('backend.layouts.app')
@section('title', 'منصة تعلم-عرض بيانات الطالب')

@section('content')

            <!-- Dashboard Content -->
            <div class="p-8 space-y-8 overflow-y-auto">
                <!-- Breadcrumbs & Title -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <nav class="flex text-sm text-slate-500 mb-1 gap-2 items-center">
                            <a class="hover:text-primary" href="#">الرئيسية</a>
                            <span class="material-symbols-outlined text-xs">chevron_left</span>
                            <a class="hover:text-primary" href="#">الطلاب</a>
                            <span class="material-symbols-outlined text-xs">chevron_left</span>
                            <span class="text-slate-900 dark:text-slate-100 font-medium">{{ $student->name }}</span>
                        </nav>
                        <h1 class="text-2xl font-extrabold tracking-tight">ملف الطالب</h1>
                    </div>
                    <div class="flex items-center gap-3">
                        <button
                            class="flex items-center gap-2 px-4 py-2 bg-red-50 text-red-600 rounded-lg text-sm font-bold hover:bg-red-100 transition-colors">
                            <span class="material-symbols-outlined text-lg">block</span>
                            إيقاف الحساب
                        </button>
                    </div>
                </div>
                <!-- Profile Header Card -->
                <div
                    class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 flex flex-col md:flex-row gap-8 items-start">
                    <div class="relative">
                        <img alt="Student" class="w-32 h-32 rounded-2xl object-cover shadow-xl"
                            data-alt="Student profile picture male professional look"
                            src="{{  $student->avatar }}" />
                    </div>
                    <div class="flex-1 space-y-4">
                        <div class="flex flex-wrap items-center gap-4">
                            <h2 class="text-2xl font-bold">{{  $student->name  }}</h2>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-y-4 gap-x-8">
                            <div class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                <span class="material-symbols-outlined">alternate_email</span>
                                <span class="text-sm">{{  $student->email }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                <span class="material-symbols-outlined">calendar_today</span>
                                <span class="text-sm">انضم في: {{  $student->created_at->format('Y M d')  }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                <span class="material-symbols-outlined">location_on</span>
                                <span class="text-sm">{{ $student->address }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-slate-600 dark:text-slate-400">
                                <span class="material-symbols-outlined">call</span>
                                <span class="text-sm" dir="ltr">{{ $student->phone }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Subscribed Courses Section -->
                <div
                    class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
                    <div class="p-6 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                        <h3 class="text-lg font-bold">الدورات المشترك بها</h3>
                        <button class="text-primary text-sm font-bold hover:underline">عرض الكل</button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-right">
                            <thead>
                                <tr class="bg-slate-50 dark:bg-slate-800/50 text-slate-500 dark:text-slate-400 text-sm">
                                    <th class="px-6 py-4 font-bold">اسم الدورة</th>
                                    <th class="px-6 py-4 font-bold">تاريخ التسجيل</th>
                                    <th class="px-6 py-4 font-bold">الحالة</th>
                                    <th class="px-6 py-4 font-bold text-center">الاجراءات</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                                <!-- Row 1 -->
                                @foreach($student->enrollments as $course)
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
    <td class="px-6 py-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600">
                <span class="material-symbols-outlined text-xl">code</span>
            </div>
            <div>
                <p class="font-bold text-sm">{{ $course->course->name }}</p>
            </div>
        </div>
    </td>

    <td class="px-6 py-4 text-sm">
        {{ $course->enrolled_at->format('Y M d') }}
    </td>
    <td class="px-6 py-4 text-sm">
        {{ $course->status }}
    </td>

    <td class="px-6 py-4 text-center">
        <button
            class="w-8 h-8 inline-flex items-center justify-center rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-400">
            <span class="material-symbols-outlined">more_vert</span>
        </button>
    </td>
</tr>
@endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection
