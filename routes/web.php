<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;

// Home route
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('courses.index');
    }

    return redirect()->route('login');
});

// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

});

// Protected routes
Route::middleware('auth')->group(function () {

    // Logout route
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Course search route
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Course resource routes
    Route::resource('courses', CourseController::class);

    Route::get('/students/data', [StudentController::class, 'data'])
    ->name('students.data');

    // Student resource routes
    Route::resource('students', StudentController::class);

});