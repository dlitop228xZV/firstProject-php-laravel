<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\student\StudentController;
use App\Http\Controllers\GroupController;

Route::post('/groups', [GroupController::class, 'store']);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students/create', function () {
    return view('student.create');
});

Route::post('/students/create', [StudentController::class, 'store'])->name('student.post');

Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
Route::match(['put', 'patch'], '/students/{student}', [StudentController::class, 'update'])->name('students.update');
Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
