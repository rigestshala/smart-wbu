<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonnelProfileController;

Route::get('profile', [PersonnelProfileController::class, 'index'])->name('personnel.profile.index');
Route::get('/redirect/personnel/profile', [PersonnelProfileController::class, 'externalProfile'])->name('personnel.profile.redirect');