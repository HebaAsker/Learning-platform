@extends('backend.layouts.app')
@section('title', 'منصة تعلم-اضافه دورة تعليمية')

@section('content')
    <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="p-8 max-w-6xl mx-auto">

            <div class="mb-8">
                <h2 class="text-3xl font-black text-slate-900 dark:text-white mb-2">إضافة كورس جديد</h2>
                <p class="text-slate-500">قم بتعبئة تفاصيل الكورس الجديد أدناه ليتم نشره على المنصة للطلاب.</p>
            </div>

            <div class="space-y-8 pb-24">

                <!-- 1. معلومات أساسية -->
                <section
                    class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">

                    <h3 class="text-xl font-bold mb-6">1. معلومات أساسية</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- اسم الكورس -->
                        <div class="space-y-2 col-span-2">
                            <label class="text-sm font-bold">عنوان الكورس</label>
                            <input type="text" name="name"
                                class="w-full h-12 rounded-lg border-slate-200 dark:border-slate-800 dark:bg-slate-950 focus:ring-primary focus:border-primary"
                                placeholder="مثال: مقدمة في علوم الحاسب">

                            @error('name')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- <!-- التصنيف -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold">تصنيف الكورس</label>

                        <select name="category_id"
                                class="w-full h-12 rounded-lg border-slate-200 dark:border-slate-800 dark:bg-slate-950 focus:ring-primary focus:border-primary">

                            <option value="">اختر التصنيف</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <p class="text-red-500 text-xs">{{ $message }}</p>
                        @enderror
                    </div> --}}

                        <!-- الوصف -->
                        <div class="space-y-2">
                            <label class="text-sm font-bold">الوصف</label>
                            <input type="text" name="description"
                                class="w-full h-12 rounded-lg border-slate-200 dark:border-slate-800 dark:bg-slate-950 focus:ring-primary focus:border-primary"
                                placeholder="وصف يظهر في بطاقة الكورس...">

                            @error('description')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </section>


                <!-- 2. السعر والحالة -->
                <section
                    class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">

                    <h3 class="text-xl font-bold mb-6">2. التسعير والحالة</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- السعر -->
                        <div class="space-y-2">
                            <label class="text-sm font-bold">السعر (ر.س)</label>

                            <input type="text" step="0.01" name="price"
                                class="w-full h-12 rounded-lg border-slate-200 dark:border-slate-800 dark:bg-slate-950 focus:ring-primary focus:border-primary"
                                placeholder="0.00">

                            @error('price')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- الحالة -->
                        <div class="space-y-2">
                            <label class="text-sm font-bold">حالة الكورس</label>

                            <select name="status"
                                class="w-full h-12 rounded-lg border-slate-200 dark:border-slate-800 dark:bg-slate-950 focus:ring-primary focus:border-primary">

                                <option value="draft">مسودة</option>
                                <option value="under_review">قيد المراجعة</option>
                                <option value="published">منشور</option>
                                <option value="suspended">موقوف</option>

                            </select>

                            @error('status')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </section>


                <div x-data="{ preview: null }" class="space-y-2">

                    <p class="text-sm font-bold text-slate-700 dark:text-slate-300">
                        صورة الكورس
                    </p>

                    <label for="imageInput"
                        class="relative border-2 border-dashed rounded-xl p-8 flex flex-col items-center justify-center transition-colors cursor-pointer group"
                        :class="preview
                            ?
                            'border-green-400 bg-green-50 dark:bg-green-900/20' :
                            'border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 hover:border-primary'">

                        <!-- Preview Image -->
                        <template x-if="preview">
                            <img :src="preview" class="max-h-40 rounded-lg mb-4 shadow">
                        </template>

                        <!-- Upload Icon -->
                        <div x-show="!preview" class="flex flex-col items-center">
                            <span class="material-symbols-outlined text-4xl text-slate-400 group-hover:text-primary mb-2">
                                cloud_upload
                            </span>

                            <p class="text-sm text-slate-600 dark:text-slate-400">
                                اسحب وافلت الصورة هنا
                            </p>

                            <p class="text-xs text-slate-400 mt-1">
                                يدعم JPG, PNG (بحد أقصى 2 ميجابايت)
                            </p>
                        </div>

                        <input type="file" name="image" id="imageInput" accept="image/*" class="hidden"
                            @change="preview = URL.createObjectURL($event.target.files[0])">
                    </label>

                    @error('image')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror

                </div>

                <!-- الفيديو الترويجي -->
                {{-- <div class="space-y-2">
            <p class="text-sm font-bold text-slate-700 dark:text-slate-300">
                الفيديو الترويجي
            </p>

            <label for="videoInput"
                class="border-2 border-dashed border-slate-200 dark:border-slate-800 rounded-xl p-8 flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-950 hover:border-primary transition-colors cursor-pointer group">

                <span
                    class="material-symbols-outlined text-4xl text-slate-400 group-hover:text-primary mb-2">
                    movie
                </span>

                <p class="text-sm text-slate-600 dark:text-slate-400">
                    اسحب وافلت الفيديو هنا
                </p>

                <p class="text-xs text-slate-400 mt-1">
                    يدعم MP4 (بحد أقصى 50 ميجابايت)
                </p>

                <input type="file"
                       name="video"
                       id="videoInput"
                       accept="video/mp4"
                       class="hidden">
            </label>

            @error('video')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div> --}}

            </div>
            </section>
            {{-- Sticky Footer زي ما هو --}}
            <div class="sticky bottom-0 bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 p-6">
                <div class="max-w-6xl mx-auto flex justify-end">
                    <button type="submit"
                        class="px-10 py-2.5 rounded-lg text-sm font-bold bg-primary text-white hover:bg-blue-700 transition-all shadow-lg shadow-primary/30">
                        حفظ الكورس
                    </button>
                </div>
            </div>

    </form>
@endsection
