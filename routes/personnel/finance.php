<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Personnel\Finance\Fees\AcademicYears as AcademicYears;
use App\Http\Controllers\Personnel\Finance\Fees\Index as Index;;

Route::get('academic_years', AcademicYears::class)->name('fees.academicYears');
Route::get('academic_year/{year}/fees', Index::class)->name('fees.index');