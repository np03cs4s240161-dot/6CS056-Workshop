<?php

use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\TokenController;
use Illuminate\Support\Facades\Route;

Route::post('/tokens', [TokenController::class, 'store'])->middleware('throttle:10,1,tokens')->name('api.tokens.store');

Route::middleware('auth:sanctum')->name('api.')->group(function (): void {
    Route::apiResource('students', StudentController::class);
    Route::apiResource('courses', CourseController::class)
        ->middlewareFor(['show', 'update', 'destroy'], 'can:manage-course,course');
});
