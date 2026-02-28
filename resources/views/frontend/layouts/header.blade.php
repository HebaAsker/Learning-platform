<header
        class="sticky top-0 z-50 w-full bg-white/80 dark:bg-background-dark/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="bg-primary p-2 rounded-lg text-white">
                        <span class="material-symbols-outlined text-3xl">school</span>
                    </div>
                    <span class="text-2xl font-bold tracking-tight text-primary">منصة تعلم</span>
                </div>
                <!-- Navigation Links -->
                <nav class="hidden md:flex items-center gap-10">
                    <a class="text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary font-medium transition-colors"
                        href="{{ route('home.index')}}">الرئيسية</a>
                    <a class="text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary font-medium transition-colors"
                        href="{{ route('all.courses') }}">الكورسات</a>
                    <a class="text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary font-medium transition-colors"
                        href="{{ route('about_us') }}">عن المنصة</a>
                    <a class="text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary font-medium transition-colors"
                        href="{{ route('contact_us') }}">تواصل معنا</a>
                </nav>
                <!-- Auth Buttons -->
                <div class="flex items-center gap-4">
                    <button
                        class="hidden sm:block text-slate-700 dark:text-slate-200 font-bold px-4 py-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-all">تسجيل
                        الدخول</button>
                    <button
                        class="bg-primary text-white font-bold px-6 py-2.5 rounded-lg hover:bg-primary/90 shadow-lg shadow-primary/20 transition-all">إنشاء
                        حساب</button>
                </div>
            </div>
        </div>
    </header>