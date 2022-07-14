<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdmissionApplicationController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('programs', [AdmissionApplicationController::class, 'getPrograms']);
  
Route::post('apliko', [AdmissionApplicationController::class, 'createApplication']);

Route::get('scholarships', [AdmissionApplicationController::class, 'getScholarships']);