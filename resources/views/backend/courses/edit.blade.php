@extends('backend.layouts.app')
@section('title', 'منصة تعلم-تعديل دورة تعليمية')

@section('content')
    <form action="{{ route('courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="p-8 max-w-6xl mx-auto">

            <div class="mb-8">
                <h2 class="text-3xl font-black text-slate-900 dark:text-white mb-2">
                    تعديل الكورس
                </h2>
                <p class="text-slate-500">
                    قم بتحديث بيانات الكورس أدناه.
                </p>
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

                            <input type="text" name="name" value="{{ old('name', $course->name) }}"
                                class="w-full h-12 rounded-lg border-slate-200 dark:border-slate-800 dark:bg-slate-950 focus:ring-primary focus:border-primary">

                            @error('name')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- الوصف -->
                        <div class="space-y-2">
                            <label class="text-sm font-bold">الوصف</label>

                            <input type="text" name="description" value="{{ old('description', $course->description) }}"
                                class="w-full h-12 rounded-lg border-slate-200 dark:border-slate-800 dark:bg-slate-950 focus:ring-primary focus:border-primary">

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

                            <input type="text" name="price" value="{{ old('price', $course->price) }}"
                                class="w-full h-12 rounded-lg border-slate-200 dark:border-slate-800 dark:bg-slate-950 focus:ring-primary focus:border-primary">

                            @error('price')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- الحالة -->
                        <div class="space-y-2">
                            <label class="text-sm font-bold">حالة الكورس</label>

                            <select name="status"
                                class="w-full h-12 rounded-lg border-slate-200 dark:border-slate-800 dark:bg-slate-950 focus:ring-primary focus:border-primary">

                                <option value="draft" {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>
                                    مسودة</option>
                                <option value="under_review"
                                    {{ old('status', $course->status) == 'under_review' ? 'selected' : '' }}>قيد المراجعة
                                </option>
                                <option value="published"
                                    {{ old('status', $course->status) == 'published' ? 'selected' : '' }}>منشور</option>
                                <option value="suspended"
                                    {{ old('status', $course->status) == 'suspended' ? 'selected' : '' }}>موقوف</option>

                            </select>

                            @error('status')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </section>


                <!-- 3. الوسائط -->
                <section
                    class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">

                    <h3 class="text-xl font-bold mb-6">3. الوسائط</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- صورة الكورس -->
                        <div 
    x-data="{ 
        preview: '{{ $course->image ? Storage::url($course->image) : '' }}' 
    }"
    class="space-y-2"
>

    <p class="text-sm font-bold text-slate-700 dark:text-slate-300">
        صورة الكورس
    </p>

    <label 
        for="imageInput"
        class="relative border-2 border-dashed rounded-xl p-8 flex flex-col items-center justify-center transition-colors cursor-pointer group overflow-hidden"
        :class="preview 
            ? 'border-green-400 bg-green-50 dark:bg-green-900/20' 
            : 'border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 hover:border-primary'">

        <!-- Preview -->
        <template x-if="preview">
            <img 
                :src="preview" 
                class="max-h-48 rounded-lg shadow mb-4 object-cover">
        </template>

        <!-- Upload UI -->
        <div x-show="!preview" class="flex flex-col items-center text-center">
            <span
                class="material-symbols-outlined text-4xl text-slate-400 group-hover:text-primary mb-2">
                cloud_upload
            </span>

            <p class="text-sm text-slate-600 dark:text-slate-400">
                اختر صورة جديدة (اختياري)
            </p>
        </div>

        <input 
            type="file" 
            name="image" 
            id="imageInput" 
            accept="image/*" 
            class="hidden"
            @change="preview = URL.createObjectURL($event.target.files[0])"
        >
    </label>

    @error('image')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror

</div>

                    </div>
                </section>

            </div>
        </div>

        <!-- Sticky Footer -->
        <div class="sticky bottom-0 bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 p-6">
            <div class="max-w-6xl mx-auto flex justify-end">
                <button type="submit"
                    class="px-10 py-2.5 rounded-lg text-sm font-bold bg-primary text-white hover:bg-blue-700 transition-all shadow-lg shadow-primary/30">
                    تحديث الكورس
                </button>
            </div>
        </div>

    </form>
@endsection
