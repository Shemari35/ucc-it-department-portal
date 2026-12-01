<?php

use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\DashboardController;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/courses', [PageController::class, 'courses'])->name('courses.index');

Route::get('/courses/{course}', [PageController::class, 'courseDetails'])->name('courses.show');

Route::get('/staff', [PageController::class, 'staff'])->name('staff.index');

Route::get('/admissions', [PageController::class, 'admissions'])->name('admissions');

Route::get('/social', [PageController::class, 'social'])->name('social');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes - require login
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('courses', AdminCourseController::class)->except(['show']);

    Route::resource('staff', AdminStaffController::class)->except(['show']);

    Route::get('/messages', [AdminMessageController::class, 'index'])
        ->name('messages.index');

    Route::get('/messages/{message}', [AdminMessageController::class, 'show'])
        ->name('messages.show');

    // User accounts are created by administrators (there is no public registration).
    Route::resource('users', AdminUserController::class)->only(['index', 'create', 'store']);
});

// Authentication routes
require __DIR__.'/auth.php';
