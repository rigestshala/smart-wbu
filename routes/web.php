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

Route::resource('student', StudentController::class)
  ->only(['show', 'update', 'create', 'store']);

// Route::prefix('student')->group(function(){
//   Route::get('create', [StudentController::class, 'index'])->name('student.create');
//   Route::post('create', [StudentController::class, 'create'])->name('student.store');
//   Route::get('{id}', [StudentController::class, 'details'])->name('student.show');
//   Route::post('{id}', [StudentController::class, 'update'])->name('student.update');
// });
