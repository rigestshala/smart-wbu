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
use App\Http\Controllers\PersonnelController;

Route::get('/', [DisplayController::class, 'index'])->name('index');

Route::resource('student', StudentController::class)
  ->only(['show', 'update', 'create', 'store']);

Route::resource('personnel', PersonnelController::class)
  ->only(['index', 'show', 'update', 'store']);
