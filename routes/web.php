<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function (): void {
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1,register');
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1,login');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('students/data', [StudentController::class, 'data'])->name('students.data');
    Route::resource('students', StudentController::class);
    Route::get('courses/search', [CourseController::class, 'search'])->name('courses.search');
    Route::resource('courses', CourseController::class)
        ->middlewareFor(['show', 'edit', 'update', 'destroy'], 'can:manage-course,course');
});
