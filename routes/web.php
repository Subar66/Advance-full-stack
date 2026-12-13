<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;

Route::get('/', function (): View {
    return view('home');
})->name('home');

Route::get('/about', function (): View {
    return view('about');
})->name('about');

Route::get('/contact', function (): View {
    return view('contact');
})->name('contact');

Route::get('/hello', function (): string {
    return 'Hello, Laravel!';
})->name('hello');

Route::get('/greet/{name?}', function (string $name = 'Guest'): string {
    return 'Hello, '.$name.'!';
})->name('greet');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class);
});
