<?php

use App\Http\Controllers\Panel\OrderController;
use App\Http\Controllers\Panel\AuthController;
use App\Http\Controllers\Panel\CourseController;
use App\Http\Controllers\Panel\LessonController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function(){
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'postLogin'])->name('login.send');


Route::middleware('auth')->group(function(){
    Route::get('/', [CourseController::class, 'index'])->name('admin-panel');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses/create', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::post('/courses/{course}/edit', [CourseController::class, 'update'])->name('courses.update');
    Route::get('/courses/{course}/destroy', [CourseController::class, 'destroy'])->name('courses.destroy');

    Route::get('/courses/{course}/lesson', [LessonController::class, 'index'])->name('lessons.index');
    Route::get('/courses/{course}/lesson/create', [LessonController::class, 'create'])->name('lessons.create');
    Route::post('/courses/{course}/lesson/create', [LessonController::class, 'store'])->name('lessons.store');
    Route::get('/lessons/{lesson}/edit', [LessonController::class, 'edit'])->name('lessons.edit');
    Route::post('/lessons/{lesson}/edit', [LessonController::class, 'update'])->name('lessons.update');
    Route::get('/lessons/{lesson}/destroy', [LessonController::class, 'destroy'])->name('lessons.destroy');
    Route::get('/lessons', [LessonController::class, 'list'])->name('lessons.list');
    Route::get('/orders', OrderController::class)->name('orders');
    });
});