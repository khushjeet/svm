<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\TeacherAuthController;
use App\Http\Controllers\Api\TeacherAttendanceController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    // quick ping to confirm API routes are loaded
    Route::get('ping', function () {
        return response()->json(['pong' => true]);
    });

    // Teacher auth (public)
    Route::post('auth/teacher/login', [TeacherAuthController::class, 'login'])
        ->name('api.auth.teacher.login')
        ->middleware('throttle:10,1');

    // Protected teacher routes (use same role middleware name as your web routes)
    Route::middleware(['auth:sanctum', 'role:teachers'])->group(function () {
        Route::get('teacher/me', [TeacherAuthController::class, 'me'])->name('api.teacher.me');
        Route::post('auth/teacher/logout', [TeacherAuthController::class, 'logout'])->name('api.auth.teacher.logout');
    });
});






Route::middleware('auth:sanctum')->group(function () {
    Route::get('/teacher-attendance', [TeacherAttendanceController::class, 'index']);
    Route::post('/teacher-attendance', [TeacherAttendanceController::class, 'store']);
    Route::get('/teacher-attendance/{id}', [TeacherAttendanceController::class, 'show']);
    Route::delete('/teacher-attendance/{id}', [TeacherAttendanceController::class, 'destroy']);
});

