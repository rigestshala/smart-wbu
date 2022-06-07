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
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\StudentController;

Route::get('/students', [DisplayController::class, 'index'])->name('index');

Route::resource('student', StudentController::class)
  ->only(['show', 'update', 'create', 'store']);

Route::get('/personnel/index', [PersonnelController::class, 'index'])->name('personnel');

Route::resource('personnel', PersonnelController::class)
  ->only(['store', 'create', 'index', 'update', 'show']);

use Intervention\Image\Facades\Image;
Route::get('/photo/{accountType}/{image}.{dim}', function($accountType, $image, $dim){
  $imageFile = storage_path("app/photos/{$accountType}/{$dim}/{$image}.jpg");

  if( file_exists( $imageFile )) return Image::make( $imageFile )->response();

  return abort(404);
})->where([
  'accountType' => 'student|personnel',
  'image'=> '[a-zA-z0-9]+',
  'dim' => 'thumb|mid|detail|big|orig'
]);
