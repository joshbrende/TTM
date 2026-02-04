<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FacilitatorDashboardController;
use App\Http\Controllers\CourseReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Course Routes
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/courses/{course:slug}/verify', [CourseController::class, 'verify'])->name('courses.verify')->middleware('auth');
Route::post('/courses/{course:slug}/verify-code', [CourseController::class, 'verifyCode'])->name('courses.verify-code')->middleware('auth');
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
    
    // Course Review Routes
    Route::post('/courses/{course:slug}/reviews', [CourseReviewController::class, 'store'])->name('courses.reviews.store');
});

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/courses/{course:slug}/codes', [AdminController::class, 'codes'])->name('codes');
    Route::post('/courses/{course:slug}/codes/generate', [AdminController::class, 'generateCodes'])->name('codes.generate');
    Route::post('/codes/{code}/toggle', [AdminController::class, 'toggleCode'])->name('codes.toggle');
    Route::delete('/codes/{code}', [AdminController::class, 'deleteCode'])->name('codes.delete');
    Route::get('/courses/{course:slug}/codes/export', [AdminController::class, 'exportCodes'])->name('codes.export');
});

// Facilitator Dashboard
Route::middleware(['auth'])->group(function () {
    Route::get('/facilitator/dashboard', [FacilitatorDashboardController::class, 'index'])->name('facilitator.dashboard');
});

// Instructor Routes
Route::middleware(['auth', 'instructor'])->prefix('instructor')->name('instructor.')->group(function () {
    Route::resource('courses', \App\Http\Controllers\Instructor\CourseController::class);
    Route::resource('courses.units', \App\Http\Controllers\Instructor\UnitController::class);
    Route::resource('courses.quizzes', \App\Http\Controllers\Instructor\QuizController::class);
    Route::resource('courses.assignments', \App\Http\Controllers\Instructor\AssignmentController::class);
});

require __DIR__.'/auth.php';
