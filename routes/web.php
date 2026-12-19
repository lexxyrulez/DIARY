<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CycleController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\NotePhotoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WealthController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'store'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/home', HomeController::class)->name('home');

    Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');
    Route::get('/notes/create', [NoteController::class, 'create'])->name('notes.create');
    Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
    Route::get('/notes/{note}', [NoteController::class, 'edit'])->name('notes.edit');
    Route::put('/notes/{note}', [NoteController::class, 'update'])->name('notes.update');
    Route::patch('/notes/{note}/pin', [NoteController::class, 'pin'])->name('notes.pin');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');

    Route::get('/photos/{photo}', [NotePhotoController::class, 'show'])->name('photos.show');
    Route::delete('/photos/{photo}', [NotePhotoController::class, 'destroy'])->name('photos.destroy');

    Route::post('/folders', [FolderController::class, 'store'])->name('folders.store');
    Route::put('/folders/{folder}', [FolderController::class, 'update'])->name('folders.update');
    Route::delete('/folders/{folder}', [FolderController::class, 'destroy'])->name('folders.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('gender:female')->group(function () {
        Route::get('/cycle', [CycleController::class, 'index'])->name('cycle.index');
        Route::post('/cycle', [CycleController::class, 'store'])->name('cycle.store');
        Route::put('/cycle/settings', [CycleController::class, 'settings'])->name('cycle.settings');
        Route::get('/cycle/{cycleLog}/edit', [CycleController::class, 'edit'])->name('cycle.edit');
        Route::put('/cycle/{cycleLog}', [CycleController::class, 'update'])->name('cycle.update');
        Route::delete('/cycle/{cycleLog}', [CycleController::class, 'destroy'])->name('cycle.destroy');
    });

    Route::middleware('gender:male')->group(function () {
        Route::get('/wealth', [WealthController::class, 'index'])->name('wealth.index');
        Route::post('/wealth', [WealthController::class, 'store'])->name('wealth.store');
        Route::get('/wealth/{wealthEntry}/edit', [WealthController::class, 'edit'])->name('wealth.edit');
        Route::put('/wealth/{wealthEntry}', [WealthController::class, 'update'])->name('wealth.update');
        Route::delete('/wealth/{wealthEntry}', [WealthController::class, 'destroy'])->name('wealth.destroy');
    });
});
