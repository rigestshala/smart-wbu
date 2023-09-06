<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CourseExamController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\Personnel\Lecturer\CourseFinalize as CourseFinalize;
use App\Http\Controllers\Personnel\Lecturer\Courses;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\StudyProgramController;
use App\Http\Controllers\SyllabusController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\Student\Index as StudentIndex;


use App\Http\Controllers\Student\Courses\Index as StudentCourses;
use App\Http\Controllers\Student\Courses\Syllabus as StudentCourseSyllabus;
use App\Http\Controllers\Student\Courses\Attendance as StudentCourseAttendance;
use App\Http\Controllers\Student\Courses\Exams as StudentCourseExams;
use App\Http\Controllers\Student\Courses\Grades as StudentCourseGrades;


use App\Http\Controllers\Personnel\StudentAffairs\Student\Edit as StudentEdit;
use App\Http\Controllers\Personnel\StudentAffairs\Student\Show as StudentShow;
use App\Http\Controllers\Personnel\StudentAffairs\Student\Update as StudentUpdate;
use App\Http\Controllers\Personnel\StudentAffairs\GradesFinalization as GradesFinalization;
use App\Http\Controllers\Personnel\StudentAffairs\GradesFinalizationAction as GradesFinalizationAction;
use App\Http\Controllers\Personnel\StudentAffairs\CourseUnblock as CourseUnblock;
use App\Http\Controllers\StudentExamGradeController;
use App\Http\Controllers\SurveyController;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use App\Services\GoogleService;


Route::get('/student/{admission}/register/', [StudentController::class, 'create'])->name('api.student.register');
Route::get('/user', fn() => \Auth::user())->name('api.auth.user');