<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\EducationController;
use App\Http\Controllers\Dashboard\ExperienceController;
use App\Http\Controllers\Dashboard\languageController;
use App\Http\Controllers\Dashboard\MessageController;
use App\Http\Controllers\Dashboard\ProjectController;
use App\Http\Controllers\Dashboard\SkillController;
use Illuminate\Support\Facades\Route;


Route::prefix('dashboard')->middleware(['auth', 'verified'])->group(function(){


Route::get('/', [DashboardController::class , 'index'] )->name('dashboard');

Route::resource('experiences', ExperienceController::class);

Route::resource('education', EducationController::class);

Route::resource('skills', SkillController::class);

Route::resource('languages', languageController::class);

Route::resource('projects', ProjectController::class);

Route::get('/message', [MessageController::class , 'messages'])->name('messages');
Route::get('/message/{message}', [MessageController::class , 'messages_show'])->name('messages.show');

Route::get('/settings', [DashboardController::class , 'settings'] )->name('settings');
Route::put('/settings', [DashboardController::class , 'settings_save'] );


});
