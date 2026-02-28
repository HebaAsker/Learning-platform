<header
    class="h-20 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 flex items-center justify-between px-8 sticky top-0 z-40">
    <div x-data="search()" class="relative w-96" @click.outside="close()">

        <div class="relative w-full">
            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                search
            </span>

            <input x-model="query" @input="debounceSearch"
                class="w-full bg-slate-100 dark:bg-slate-800 border-none rounded-xl pr-11 pl-4 h-11 focus:ring-2 focus:ring-primary/20 text-sm"
                placeholder="ابحث عن كورس أو طالب ..." type="text" />
        </div>

        <!-- Dropdown -->
        <div x-show="open" x-transition
            class="absolute mt-2 w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl shadow-xl z-50">

            <!-- Loading -->
            <div x-show="loading" class="p-4 text-sm text-slate-500">
                جاري البحث...
            </div>

            <!-- Results -->
            <div x-show="!loading">

                <!-- Courses -->
                <template x-if="courses.length">
                    <div class="p-3 border-b dark:border-slate-800">
                        <p class="text-xs text-slate-400 mb-2">الكورسات</p>
                        <template x-for="course in courses" :key="course.id">
                            <a :href="`{{ url('Lecturer/courses') }}/${course.id}`"
                                class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-sm"
                                x-text="course.name"></a>
                        </template>
                    </div>
                </template>

                <!-- Students -->
                <template x-if="students.length">
                    <div class="p-3">
                        <p class="text-xs text-slate-400 mb-2">الطلاب</p>
                        <template x-for="student in students" :key="student.id">
                            <a :href="`{{ url('Lecturer/students') }}/${student.id}`"
                                class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-sm"
                                x-text="student.name"></a>
                        </template>
                    </div>
                </template>

                <!-- Empty -->
                <div x-show="!courses.length && !students.length" class="p-4 text-sm text-slate-500">
                    لا يوجد نتائج
                </div>

            </div>
        </div>

    </div>
    <div class="flex items-center gap-4">
        <button
            class="w-11 h-11 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center relative hover:bg-slate-200 transition-colors">
            <span class="material-symbols-outlined text-slate-600 dark:text-slate-300">notifications</span>
            <span
                class="absolute top-2.5 left-2.5 w-2.5 h-2.5 bg-red-500 border-2 border-white dark:border-slate-900 rounded-full"></span>
        </button>
        <div class="h-8 w-px bg-slate-200 dark:bg-slate-800 mx-2"></div>
        <a href="{{ route('courses.create') }}"
            class="bg-primary text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-lg shadow-primary/25 flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">add</span>
            إضافة كورس جديد
        </a>
    </div>
</header>
