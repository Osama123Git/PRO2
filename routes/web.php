<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;



// بدون تحقق تسجيل دخول (مفيد أثناء التطوير)
Route::resource('tasks', TaskController::class);

Route::resource('users', UserController::class);

Route::get('/home', function () {
    return view('home');
})->name('home');

// أو لو عندك نظام تسجيل دخول وفاكر تحمي المسارات:
// Route::resource('tasks', TaskController::class)->middleware('auth');

