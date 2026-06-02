<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\ProjectController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::resource(
    'profile',
    ProfileController::class
)->middleware('auth');

Route::resource(
    'skills',
    SkillController::class
)->middleware('auth');

Route::resource(
    'projects',
    ProjectController::class
)->middleware('auth');

require __DIR__.'/auth.php';