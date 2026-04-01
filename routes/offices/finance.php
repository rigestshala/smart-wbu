<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Personnel\Finance\Fees\AcademicYears as AcademicYears;
use App\Http\Controllers\Personnel\Finance\Fees\Index as Index;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\PrintController;

Route::get('academic_years', AcademicYears::class)->name('fees.academicYears');
Route::get('academic_year/{year}/fees', Index::class)->name('fees.index');



// Finance
Route::resource('fees', FeeController::class)->only(['index', 'show']);
Route::get('/fees/create/{academicYear}', [FeeController::class, 'create'])->name('fees.create');
Route::post('/fees/store/{id}', [FeeController::class, 'store'])->name('fees.store');
Route::get('/fees/edit/{academicYear}', [FeeController::class, 'edit'])->name('fees.edit');
Route::post('/fees/update/{academicYear}', [FeeController::class, 'update'])->name('fees.update');
Route::get('fee/category/create', [FeeController::class, 'createCategory'])->name('fee.category.create');
Route::post('fee/category/store', [FeeController::class, 'storeCategory'])->name('fee.store.category');

Route::get('finance/students', [FinanceController::class, 'students'])->name('finance.students');
Route::get('finance/student/{student}/show', [FinanceController::class, 'showStudent'])->name('finance.student.show');
Route::post('finance-status/{student}/update', [FinanceController::class, 'updateStatus'])->name('finance.status.update');
Route::get('finance/student/{student}/edit-scholarship', [FinanceController::class, 'editScholarship'])->name('finance.scholarship.edit');
Route::post('finance/student/{student}/update-scholarship', [FinanceController::class, 'updateScholarshipPercent'])->name('finance.scholarshipPercent.update');
Route::post('finance/student/{student}/suspend', [FinanceController::class, 'suspendStudent'])->name('finance.student.suspend');
Route::post('finance/students', [FinanceController::class, 'students'])->name('finance.search.students');
Route::get('finance/student/{student}/transcript', [FinanceController::class, 'studentTranscript'])->name('finance.student.transcript');
Route::get('finance/student/{student}/transcript/special', [FinanceController::class, 'studentSpecialTranscript'])->name('finance.student.transcript.special');