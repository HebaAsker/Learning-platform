<aside
    class="w-72 bg-white dark:bg-slate-900 border-l border-slate-200 dark:border-slate-800 flex flex-col fixed h-full z-50">
    <div class="p-6 flex items-center gap-3">
        <div class="bg-primary rounded-xl p-2 flex items-center justify-center text-white shadow-lg shadow-primary/20">
            <span class="material-symbols-outlined text-2xl">school</span>
        </div>
        <div>
            <h1 class="text-xl font-bold tracking-tight text-primary">منصة تعلم</h1>
            <p class="text-xs text-slate-500">الإدارة المركزية</p>
        </div>
    </div>
    <nav class="flex-1 mt-6 px-4 space-y-2">
        <a class="flex items-center gap-3 px-4 py-3 rounded-lg active-link transition-all group"
            href="{{ route('lecturer.dashboard') }}">
            <span class="material-symbols-outlined text-xl">dashboard</span>
            <span class="font-medium">الرئيسية</span>
        </a>
        <!-- Courses Menu -->
        <div x-data="{ open: false }" class="space-y-1">

            <!-- Main Link -->
            <button @click="open = !open"
                class="w-full flex items-center justify-between gap-3 px-4 py-3 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group">

                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-xl group-hover:text-primary">book</span>
                    <span class="font-medium">إدارة الكورسات</span>
                </div>

                <span class="material-symbols-outlined transition-transform" :class="open ? 'rotate-180' : ''">
                    expand_more
                </span>
            </button>

            <!-- Dropdown -->
            <div x-show="open" x-transition class="mr-8 space-y-1">

                <a href="{{ route('courses.index') }}"
                    class="block px-4 py-2 rounded-lg text-sm text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-primary transition">
                    عرض الكورسات
                </a>

                <a href="{{ route('courses.create') }}"
                    class="block px-4 py-2 rounded-lg text-sm text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-primary transition">
                    إضافة كورس
                </a>

            </div>
        </div>
        <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group"
            href="{{ route('students.index') }}">
            <span class="material-symbols-outlined text-xl group-hover:text-primary">group</span>
            <span class="font-medium">الطلاب</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group"
            href="#">
            <span class="material-symbols-outlined text-xl group-hover:text-primary">payments</span>
            <span class="font-medium">المدفوعات</span>
        </a>
        <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800">
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group"
                href="#">
                <span class="material-symbols-outlined text-xl group-hover:text-primary">settings</span>
                <span class="font-medium">الإعدادات</span>
            </a>
        </div>
    </nav>
    <div class="p-6 border-t border-slate-100 dark:border-slate-800">
        <div class="bg-primary/5 rounded-xl p-4 flex items-center gap-3">
            <img alt="Admin Profile" class="w-10 h-10 rounded-full border-2 border-primary/20"
                data-alt="Professional male admin profile picture"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDYLQTiXGZbRTS8anyIdAXwCx-I2cHPYM9UPXLkLLkaYUJWC7i4EfdK3BxVNcupfgC3oqwut7nO1EtnROyzls7U-YPbNS1EReGU8DQLz_4F7qrMlHOUqIx0Zucb8giv7QVrXQr4JnsUyRNcOMeXDu_Cd2T06jIPoL77ATuAojJd8NPTK-gVyDX8JORuTyxCx2_we0jSv6ZYwi3XNJRH6R-CBcFERob7KzQ1Y4OJGauB1fkqnx3KBukKekoxZWSAZv7CrDI1kxWruK0" />
            <div class="overflow-hidden">
                <p class="text-sm font-bold truncate">أحمد العلي</p>
                <p class="text-xs text-slate-500 truncate">مدير النظام</p>
            </div>
        </div>
    </div>
</aside>
