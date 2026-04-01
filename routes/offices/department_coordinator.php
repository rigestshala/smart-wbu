<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentCoordinatorController;

Route::prefix('department_coordinator')->group(function () {
    Route::get('students', [DepartmentCoordinatorController::class, 'students'])->name('dep_coordinator.students');
    Route::get('student/{student}/curriculum', [DepartmentCoordinatorController::class, 'studentCurriculum'])->name('dep_coordinator.student.curriculum');
    Route::get('courses', [DepartmentCoordinatorController::class, 'departmentCourses'])->name('dep_coordinator.courses');
    Route::post('students', [DepartmentCoordinatorController::class, 'students'])->name('dep_coordinator.searchStudents');
});
