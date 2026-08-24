<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\LanguageController;
use App\Http\Controllers\Dashboard\ProjectController;
use App\Http\Controllers\Dashboard\MessageController;

Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::get('/resume', [FrontController::class, 'resume'])->name('front.resume');
Route::get('/projects', [FrontController::class, 'projects'])->name('front.projects');
Route::get('/projects/{project}', [FrontController::class, 'showProject'])->name('projects.show');
Route::get('/contact', [FrontController::class, 'contact'])->name('front.contact');
Route::post('/contact', [FrontController::class, 'contact_mail']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/settings', [DashboardController::class, 'settings'])->name('dashboard.settings');
    Route::post('/dashboard/settings', [DashboardController::class, 'settings_save'])->name('settings.update');
    Route::get('/dashboard/settings', [DashboardController::class, 'edit'])->name('settings.edit');
    Route::put('/dashboard/settings', [DashboardController::class, 'update'])->name('settings.update');

    Route::resource('dashboard/languages', LanguageController::class)->names('languages');
    Route::resource('dashboard/projects', ProjectController::class)->names('projects');
    Route::resource('dashboard/messages', MessageController::class)->names('messages')->only(['index', 'show']);
});

require __DIR__ . '/auth.php';
