<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonnelProfileController;

Route::get('profile', [PersonnelProfileController::class, 'index'])->name('personnel.profile.index');
Route::get('profile/edit', [PersonnelProfileController::class, 'edit'])->name('personnel.profile.edit');