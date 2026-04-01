<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Personnel\DepartmentHead\DepartmentCourses as DepartmentCourses;
use App\Http\Controllers\Personnel\DepartmentHead\CourseDetails as CourseDetails;
use App\Http\Controllers\Personnel\DepartmentHead\Curriculums as Curriculums;
use App\Http\Controllers\DepartmentHeadController;
use App\Http\Controllers\SyllabusController;

Route::prefix('department')->name('dep_head.')->group(function () {
    Route::get('/courses', DepartmentCourses::class)->name('department.courses');
    Route::get('/course/{course}', CourseDetails::class)->name('course.show');
    Route::get('/program/{program}/curriculum/{startYear?}', Curriculums::class)->name('curriculums');
    Route::get('/program/{program}/curriculum/{startYear?}/export', [DepartmentHeadController::class, 'export_curriculum'])->name('curriculum.export');
    Route::get('/students', [DepartmentHeadController::class, 'students'])->name('department.students');
    Route::post('/students', [DepartmentHeadController::class, 'students'])->name('department.searchStudents');
    Route::get('/{course}/syllabus', [SyllabusController::class, 'show'])->name('syllabus.show');
});

Route::post('course/approve/{course}', [SyllabusController::class, 'approve'])->name('dep_head.course.approve_syllabus');
Route::post('course/reject/{course}', [SyllabusController::class, 'reject'])->name('dep_head.course.reject_syllabus');
