<?php
use App\Http\Controllers\PersonnelCourseController;
use App\Http\Controllers\PersonnelController;

Route::resource('personnel', PersonnelController::class)
    ->only(['store', 'create', 'index', 'update', 'show']);
Route::post('personnel', [PersonnelController::class, 'index'])->name('searchPersonnel');

Route::get('course_appointment', [PersonnelCourseController::class, 'index'])->name('course.appointment');
Route::post('course_appointment', [PersonnelCourseController::class, 'search'])->name('searchCourseAppointments');

Route::post('course_appointment/store', [PersonnelCourseController::class, 'store'])->name('course.appointment.store');
Route::delete('course_appointment/{course}',[PersonnelCourseController::class, 'destroy'])->name('course.appointment.destroy');
