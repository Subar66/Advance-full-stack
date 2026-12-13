<?php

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

Route::get('/courses/search', [CourseController::class, 'search'])->name('courses.search');
Route::get('/students/data', [StudentController::class, 'data'])->name('students.data');

Route::resource('students', StudentController::class);
Route::resource('courses', CourseController::class);
