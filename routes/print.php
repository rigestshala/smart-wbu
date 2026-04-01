<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrintController;


Route::get('student/{student}/contract/{lang}', [PrintController::class, 'studentContract'])->where('lang', 'sq|en')->name('print.contract');
Route::get('student/certificate/{student}/{lang}', [PrintController::class, 'studentCertificate'])->where('lang', 'sq|en')->name('print.certificate');
Route::get('student/{student}/termination-document/{lang}', [PrintController::class, 'terminationDocument'])->where('lang', 'sq|en')->name('print.termination.document');
Route::get('student/{student}/graduation-certificate/{lang}', [PrintController::class, 'graduationCertificate'])->name('print.graduationCertificate');
Route::get('student/{student}/course/descriptions/{lang}', [PrintController::class, 'studentCourseDesc'])->where('lang', 'sq|en')->name('print.courseDesc');

Route::get('student/{student}/progress/report', [PrintController::class, 'progressReport'])->name('print.progressReport');

Route::get('course/{course}/{docType}/attendance-list', [PrintController::class, 'courseAttendanceList'])->name('print.courseAttendanceList');

Route::get('course/{course}/attendance-list', [PrintController::class, 'combinedCourseAttendanceList'])->name('print.courseAttendanceListCombined');

Route::get('course/{course}/attendance-list-single', [PrintController::class, 'courseAttendanceSingle'])->name('print.courseAttendanceListSingle');

Route::get('course/{course}/exam/{exam}/attendance-list', [PrintController::class, 'examAttendanceList'])->name('print.examAttendanceList');
Route::get('course/{course}/exam/{exam}/attendance-list-with-codes', [PrintController::class, 'examAttendanceListWithCodes'])->name('print.examAttendanceListWithCodes');

Route::get('course/{course}/exam/{exam}/points-list', [PrintController::class, 'gradesListPoints'])->name('print.gradesListPoints');

Route::get('course/{course}/grades-final-evaluation', [PrintController::class, 'gradesFinalEvaluation'])->name('print.gradesFinalEvaluation');

Route::get('student/{student}/registration-form/{lang}', [PrintController::class, 'registrationForm'])->name('print.registrationForm');

Route::get('course/{course}/syllabus/print/{lang?}', [PrintController::class, 'courseSyllabus'])->name('print.courseSyllabus');