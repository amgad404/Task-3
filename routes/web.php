<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\SubjectController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/classes', [SchoolClassController::class, 'index'])->name('classes.index')->middleware("auth");
Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index')->middleware("auth");

Route::get('/classes/{id}', [SchoolClassController::class, 'destroy'])->name('classes.delete')->middleware("auth");
Route::get('/subjects/{id}', [SubjectController::class, 'destroy'])->name('subjects.delete')->middleware("auth");

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
