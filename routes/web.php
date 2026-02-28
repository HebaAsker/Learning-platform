<?php

use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\WebController;
use App\Http\Controllers\Lecturer\CourseController;
use App\Http\Controllers\Lecturer\DashboardController;
use App\Http\Controllers\Lecturer\StudentController;
use Illuminate\Support\Facades\Route;




// Route::get('/my_courses', function () {
//     return view('frontend.courses.enrollerd_courses');
// });


Route::prefix('web')->group(function () {
    Route::resource('home', WebController::class);
    Route::get('courses', [WebController::class, 'showcourses'])->name('all.courses');
    Route::get('/contact_us', [ContactController::class,'index'])->name('contact_us');
    Route::post('/contact_us', [ContactController::class,'store'])->name('contact.store');
    Route::get('/about_us', function () {
        return view('frontend.about');
    })->name('about_us');
});



Route::prefix('Lecturer')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('lecturer.dashboard');
    Route::resource('courses', CourseController::class)->except(['show']);
    Route::resource('students', StudentController::class);
    Route::get('/search', [DashboardController::class, 'search'])->name('search');
});
