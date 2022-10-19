<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdmissionApplicationController;
use App\Http\Controllers\Api\AdvisorController;
use App\Models\StudyProgram;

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
//admission routes
Route::get('programs', [AdmissionApplicationController::class, 'getPrograms']);

Route::post('apliko', [AdmissionApplicationController::class, 'createApplication']);

Route::get('scholarships', [AdmissionApplicationController::class, 'getScholarships']);

//it advisors routes
Route::get('study-programs', [AdvisorController::class, 'getPrograms']);

Route::get('program-lecturers/{program}', [AdvisorController::class, 'getProgramLecturers']);

Route::get('program-students/{program}', [AdvisorController::class, 'getProgramStudents']);

Route::post('store', [AdvisorController::class, 'store']);
