<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Personnel\DepartmentHead\GradesFinalization as GradesFinalization;
use App\Http\Controllers\Personnel\DepartmentHead\Statistics as Statistics;
use App\Http\Controllers\Personnel\DepartmentHead\Curriculums as Curriculums;

Route::get('grades/finalization', GradesFinalization::class)->name('dep_head.grades.finalization');
Route::get('grades/statistics', Statistics::class)->name('dep_head.grades.statistics');
Route::get('department/program/{program}/curriculum', Curriculums::class)->name('dep_head.curriculums');