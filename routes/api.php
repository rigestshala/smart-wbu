<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdmissionApplicationController;
use App\Http\Controllers\Api\AdvisorController;
use App\Http\Controllers\StudentExamGradeController;
use App\Http\Controllers\StudyProgramController;
use App\Models\Course;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\AdmissionPostRequest;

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

Route::get('/{lang}/study-program/{studyProgram}/curriculums', [StudyProgramController::class, 'showCurriculaCoursesJson']);

Route::post('apliko', [AdmissionApplicationController::class, 'createApplication']);

Route::post('admissions/application', [AdmissionApplicationController::class, 'createApplicationFromNewWeb']);

Route::middleware(['api.token', 'api.modify-admission-request-data'])->group(function () {
    Route::post('admissions', [\App\Http\Controllers\Api\AdmissionController::class, 'store']);
    Route::get('admissions', [\App\Http\Controllers\Api\AdmissionController::class, 'store']);
});


Route::post('scholarship/application', [AdmissionApplicationController::class, 'createScholarshipApplication']);

Route::get('scholarships', [AdmissionApplicationController::class, 'getScholarships']);

//it advisors routes
Route::get('study-programs', [AdvisorController::class, 'getPrograms']);

Route::get('program-lecturers/{program}', [AdvisorController::class, 'getProgramLecturers']);

Route::get('program-students/{program}', [AdvisorController::class, 'getProgramStudents']);

Route::post('/lecturer/finalize_course_grades', function(){
    $course_id = request()->input('course_id');
    $course = App\Models\Course::findOrFail($course_id);
    App\Jobs\GeneratePdf::dispatch($course)
        ->delay(now()->addMinutes(1));

    return ['status' => true];
});

Route::get('course/{course}/pdf-generations', function(Course $course){
    $pdfGenerations = DB::table('pdfs_generation')
        ->where('data', 'LIKE', '%course_id: ' . $course->id . '%')
        ->get();
    dd($pdfGenerations);
});

Route::get('course/{course}/calculate/grade/status', [StudentExamGradeController::class, 'getCourseCalculateGradeStatus'])->name('api.course.calculate.grade.status');

Route::post('store', [AdvisorController::class, 'store']);