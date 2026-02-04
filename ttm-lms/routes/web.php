<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\EnrollmentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Course Routes
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('courses.show');
Route::post('/courses/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll')->middleware('auth');

// Learning Routes (require enrollment)
Route::middleware(['auth'])->group(function () {
    Route::get('/courses/{course:slug}/learn', [CourseController::class, 'learn'])->name('courses.learn');
    Route::get('/courses/{course:slug}/units/{unit:slug}', [UnitController::class, 'show'])->name('units.show');
    Route::post('/courses/{course:slug}/units/{unit}/complete', [UnitController::class, 'complete'])->name('units.complete');
    
    // Quiz Routes
    Route::get('/courses/{course:slug}/quizzes/{quiz:slug}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/courses/{course:slug}/quizzes/{quiz}/start', [QuizController::class, 'start'])->name('quizzes.start');
    Route::post('/courses/{course:slug}/quizzes/{quiz}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');
    Route::get('/courses/{course:slug}/quizzes/{quiz}/results/{attempt}', [QuizController::class, 'results'])->name('quizzes.results');
    
    // Assignment Routes
    Route::get('/courses/{course:slug}/assignments/{assignment:slug}', [AssignmentController::class, 'show'])->name('assignments.show');
    Route::post('/courses/{course:slug}/assignments/{assignment}/submit', [AssignmentController::class, 'submit'])->name('assignments.submit');
});

// Instructor Routes
Route::middleware(['auth', 'instructor'])->prefix('instructor')->name('instructor.')->group(function () {
    Route::resource('courses', \App\Http\Controllers\Instructor\CourseController::class);
    Route::resource('courses.units', \App\Http\Controllers\Instructor\UnitController::class);
    Route::resource('courses.quizzes', \App\Http\Controllers\Instructor\QuizController::class);
    Route::resource('courses.assignments', \App\Http\Controllers\Instructor\AssignmentController::class);
});

// Authentication Routes (if using Laravel Breeze)
require __DIR__.'/auth.php';
