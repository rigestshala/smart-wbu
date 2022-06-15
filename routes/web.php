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

use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;

Route::middleware(['auth'])->group(function () {
  
  Route::resource('student', StudentController::class)
  ->only(['store', 'create', 'index', 'update', 'show']);

  Route::resource('personnel', PersonnelController::class)
  ->only(['store', 'create', 'index', 'update', 'show']);

  // Route::get('/students', [DisplayController::class, 'index'])
  // ->name('index');

  // Route::get('/personnel/index', [PersonnelController::class, 'index'])->name('personnel');

  // Route::get('/login', [LoginController::class, 'login_view'])
  // ->name('login_view');

  // Route::post('login', [LoginController::class, 'login'])
  // ->name('login');

  // Route::post('logout', [LoginController::class, 'logout'])
  // ->name('logout');

  Route::get('/photo/{accountType}/{image}.{dim}', function($accountType, $image, $dim){
    $imageFile = storage_path("app/photos/{$accountType}/{$dim}/{$image}.jpg");
    
    if( file_exists( $imageFile )) return Image::make( $imageFile )->response();
    
    return abort(404);
  })->where([
    'accountType' => 'student|personnel',
    'image'=> '[a-zA-z0-9]+',
    'dim' => 'thumb|mid|detail|big|orig'
  ]);
});

Auth::routes(['register' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
