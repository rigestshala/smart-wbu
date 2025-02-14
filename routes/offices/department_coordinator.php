<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentCoordinatorController;

Route::prefix('department_coordinator')->group(function () {
    Route::get('students', [DepartmentCoordinatorController::class, 'students'])->name('dep_coordinator.students');
    Route::post('students', [DepartmentCoordinatorController::class, 'students'])->name('dep_coordinator.searchStudents');
});
