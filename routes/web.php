<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
Route::redirect('/', '/courses');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{id}', [CourseController::class, 'show'])->whereNumber('id')->name('courses.show');
