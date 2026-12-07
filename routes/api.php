<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);

Route::get('/courses', [DashboardController::class, 'courses']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [UserController::class, 'logout']);

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/course/{course}', [CourseController::class, 'course_edit']);
    Route::post('/course/store', [CourseController::class, 'course_addform']);
    Route::post('/course/{course}', [CourseController::class, 'course_editform']);
    Route::delete('/course/{course}', [CourseController::class, 'course_delete']);

    Route::get('/application/my', [AppController::class, 'application_list']);
    Route::get('/application/admin', [AppController::class, 'application_admin']);
    Route::get('/application/room/{id}', [AppController::class, 'application_room']);
    Route::post('/application/store', [AppController::class, 'application_addform']);
    Route::post('/application/{application}/status', [AppController::class, 'application_update_status']);
    Route::post('/application/{application}/review', [AppController::class, 'application_review']);
});
