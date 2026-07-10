<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HistoryController;

Route::get('/', function () {
    return view('welcome');
});

// Auth routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HistoryController::class, 'index'])->name('dashboard');

    // Histories
    Route::get('/histories/create', [HistoryController::class, 'create'])->name('histories.create');
    Route::post('/histories', [HistoryController::class, 'store'])->name('histories.store');
    Route::post('/histories/search', [HistoryController::class, 'search'])->name('histories.search');
    Route::get('/histories/{ci}', [HistoryController::class, 'show'])->name('histories.show');
    Route::get('/histories/{ci}/edit', [HistoryController::class, 'edit'])->name('histories.edit');
    Route::put('/histories/{ci}', [HistoryController::class, 'update'])->name('histories.update');
    Route::delete('/histories/{ci}', [HistoryController::class, 'destroy'])->name('histories.destroy');
});
