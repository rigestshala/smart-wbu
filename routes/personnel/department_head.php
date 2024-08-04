<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Personnel\DepartmentHead\DepartmentCourses as DepartmentCourses;
use App\Http\Controllers\Personnel\DepartmentHead\CourseDetails as CourseDetails;
use App\Http\Controllers\Personnel\DepartmentHead\RegistrationStatistics as RegistrationStatistics;
use App\Http\Controllers\Personnel\DepartmentHead\Curriculums as Curriculums;

Route::get('department/courses', DepartmentCourses::class)->name('dep_head.department.courses');
Route::get('department/course/{course}', CourseDetails::class)->name('dep_head.course.show');
Route::get('student/registration/statistics/{program?}/{department?}', RegistrationStatistics::class)->name('dep_head.registration.statistics');
Route::get('department/program/{program}/curriculum/{startYear?}', Curriculums::class)->name('dep_head.curriculums');