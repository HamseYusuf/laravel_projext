<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StudentController;


Route::get('/', [PageController::class , 'index'])->name('index_page');
Route::get('/about',[PageController::class , 'about'])->name('about_page');
Route::get('/students',[StudentController::class , 'index'])->name('students.student_list');
Route::get('/students/create',[StudentController::class , 'create'])->name('students.create');
Route::post('/students/store',[StudentController::class , 'store'])->name('students.store');
Route::get('/student/{student}',[StudentController::class , 'show'])->name('students.show');
Route::get('/student/{student}/edit',[StudentController::class , 'edit'])->name('students.edit');
Route::put('/student/{student}/update',[StudentController::class , 'update'])->name('students.update');
Route::get('/student/{student}/delete',[StudentController::class , 'destroy'])->name('students.delete');

