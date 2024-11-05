<?php
use App\Http\Controllers\PersonnelCourseController;
use App\Http\Controllers\PersonnelController;
use Illuminate\Support\Facades\Route;

Route::get('personnel/teaching-load', [PersonnelController::class, 'teachingLoad'])->name('personnel.teaching_load.index');
Route::get('personnel/{personnel}/teaching-load', [PersonnelController::class, 'showTeachingLoad'])->name('personnel.teaching_load.show');
Route::resource('personnel', PersonnelController::class)
    ->only(['create', 'index', 'update', 'show']);
Route::post('personnel', [PersonnelController::class, 'index'])->name('searchPersonnel');
Route::post('personnel/store', [PersonnelController::class, 'store'])->name('personnel.store');
Route::get('personnel/{personnel}/courses-over-years', [PersonnelController::class, 'coursesOverYears'])->name('personnel.coursesOverYears');

Route::get('course_appointment', [PersonnelCourseController::class, 'index'])->name('course.appointment');
Route::post('course_appointment', [PersonnelCourseController::class, 'search'])->name('searchCourseAppointments');

Route::post('course_appointment/store', [PersonnelCourseController::class, 'store'])->name('course.appointment.store');
Route::post('course_appointment/{course}/update', [PersonnelCourseController::class, 'update'])->name('course.appointment.update');
Route::delete('course_appointment/{course}',[PersonnelCourseController::class, 'destroy'])->name('course.appointment.destroy');
