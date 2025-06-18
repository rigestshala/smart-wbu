<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Personnel\DepartmentHead\DepartmentCourses as DepartmentCourses;
use App\Http\Controllers\Personnel\DepartmentHead\CourseDetails as CourseDetails;
use App\Http\Controllers\Personnel\DepartmentHead\Curriculums as Curriculums;
use App\Http\Controllers\DepartmentHeadController;

Route::get('department/courses', DepartmentCourses::class)->name('dep_head.department.courses');
Route::get('department/course/{course}', CourseDetails::class)->name('dep_head.course.show');
Route::get('department/program/{program}/curriculum/{startYear?}', Curriculums::class)->name('dep_head.curriculums');
Route::get('department/program/{program}/curriculum/{startYear?}/export', [DepartmentHeadController::class, 'export_curriculum'])->name('dep_head.curriculum.export');
Route::get('department/students', [DepartmentHeadController::class, 'students'])->name('dep_head.department.students');
Route::post('department/students', [DepartmentHeadController::class, 'students'])->name('dep_head.department.searchStudents');