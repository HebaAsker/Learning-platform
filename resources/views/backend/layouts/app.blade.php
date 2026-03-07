<!DOCTYPE html>

<html dir="rtl" lang="ar">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'منصة تعلم')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700&amp;family=Noto+Sans+Arabic:wght@400;500;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#135bec",
                        "background-light": "#f6f6f8",
                        "background-dark": "#101622",
                    },
                    fontFamily: {
                        "display": ["Manrope", "Noto Sans Arabic", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Noto Sans Arabic', 'Manrope', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .active-link {
            background-color: rgba(19, 91, 236, 0.1);
            color: #135bec;
            border-right: 4px solid #135bec;
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 antialiased">
    <div class="flex min-h-screen">
        <!-- Sidebar Navigation -->
        @include('backend.layouts.sidebar')
        <!-- Main Content Area -->
        <main class="flex-1 mr-72">
            <!-- Header -->
            @include('backend.layouts.header')

            @yield('content')
        </main>
    </div>


    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/10 backdrop-md">

            <div class="w-full max-w-2xl mx-6 bg-white dark:bg-slate-900 rounded-3xl shadow-2xl p-12 text-center space-y-8"
                x-transition.scale>

                <!-- أيقونة النجاح -->
                <div class="flex justify-center">
                    <div
                        class="w-28 h-28 flex items-center justify-center rounded-full bg-green-100 dark:bg-green-900/30">
                        <span class="material-symbols-outlined text-6xl text-green-600 dark:text-green-400">
                            check_circle
                        </span>
                    </div>
                </div>

                <!-- العنوان -->
                <h2 class="text-2xl font-extrabold text-slate-800 dark:text-white">
                    {{ session('success') }}
                </h2>


                <!-- زرار -->
                <div class="pt-4">
                    <button @click="show = false"
                        class="px-8 py-3 text-base font-bold rounded-xl bg-green-600 text-white hover:bg-green-700 transition">
                        حسنا 👍
                    </button>
                </div>

            </div>

        </div>
    @endif




    <script>

        // Alpine.js
        function search() {
            return {
                query: '',  // النص اللي المستخدم بيكتبه في البحث
                courses: [],
                students: [],
                loading: false,
                open: false,
                timer: null,

                debounceSearch() {
                    clearTimeout(this.timer);

                    if (this.query.length < 2) {
                        this.close();
                        return;
                    }

                    this.timer = setTimeout(() => {
                        this.search();
                    }, 300);
                },

                search() {
                    this.loading = true;
                    this.open = true;

                    fetch(`{{ route('search') }}?search=${encodeURIComponent(this.query)}`)  //النص اللي المستخدم بيكتبه في البحث
                        .then(res => res.json())
                        .then(data => {
                            this.courses = data.courses;
                            this.students = data.students;
                        })
                        .finally(() => {
                            this.loading = false;
                        });
                },

                close() {
                    this.open = false;
                    this.courses = [];
                    this.students = [];
                }
            }
        }
    </script>
</body>

</html>
