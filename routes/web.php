<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChildController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ChildScheduleController;
use App\Http\Controllers\CourseScheduleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScheduleExportController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register.show');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::resource('children', ChildController::class)->except(['show']);
    Route::resource('courses', CourseController::class)->except(['show']);

    Route::get('children/{child}/schedule', [ChildScheduleController::class, 'edit'])
        ->name('children.schedule.edit');
    Route::put('children/{child}/schedule', [ChildScheduleController::class, 'update'])
        ->name('children.schedule.update');

    Route::get('courses/{course}/schedule', [CourseScheduleController::class, 'edit'])
        ->name('courses.schedule.edit');
    Route::put('courses/{course}/schedule', [CourseScheduleController::class, 'update'])
        ->name('courses.schedule.update');

    Route::get('children/{child}/export/pdf', [ScheduleExportController::class, 'childPdf'])
        ->name('children.export.pdf');
    Route::get('courses/{course}/export/pdf', [ScheduleExportController::class, 'coursePdf'])
        ->name('courses.export.pdf');
});
