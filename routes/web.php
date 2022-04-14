<?php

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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', 'DisplayController@index')->name('index');

Route::get('/create-student', 'StudentController@index')->name('student.create');
Route::post('/create-student', 'StudentController@create_student')->name('student.create');
Route::get('/student-details/{id}', 'StudentController@details')->name('student.details');
Route::post('/edit-student/{id}', 'StudentController@update')->name('student.update');