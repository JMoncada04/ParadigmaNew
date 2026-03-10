<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrrollmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('students', [StudentController::class, 'index'])->name('students.index');
    Route::get('teachers', [TeacherController::class, 'index'])->name('teachers.index');
    Route::get('course', [CourseController::class, 'index'])->name('course.index');
    Route::get('course/create', [CourseController::class, 'create'])->name('course.create');
    Route::get('enrrollment', [EnrrollmentController::class, 'index'])->name('enrrollment.index');
    Route::get('enrrollment/create', [EnrrollmentController::class, 'create'])->name('enrrollment.create');
});

require __DIR__.'/auth.php';
