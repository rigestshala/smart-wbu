<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\DisplayController;
use App\Http\Controllers\StudentController;

Route::get('/', [DisplayController::class, 'index'])->name('index');

Route::get('create-student', [StudentController::class, 'index'])->name('student.create');
Route::post('create-student', [StudentController::class, 'create_student'])->name('student.create');
Route::get('student-details/{id}', [StudentController::class, 'details'])->name('student.details');
Route::post('edit-student/{id}', [StudentController::class, 'update'])->name('student.update');
