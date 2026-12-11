<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StatController;
use App\Http\Controllers\AuthController;

// Routes publiques (accessibles à tout le monde)
Route::get('/dashboard', [StatController::class, 'index'])->name('dashboard');
Route::get('/stats/data', [StatController::class, 'data'])->name('stats.data');

// Routes d'authentification
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes protégées (réservées à l'administrateur connecté)
Route::middleware('auth')->group(function () {
    Route::get('/stats/create', [StatController::class, 'create'])->name('stats.create');
    Route::post('/stats', [StatController::class, 'store'])->name('stats.store');
    Route::get('/stats/{stat}/edit', [StatController::class, 'edit'])->name('stats.edit');
    Route::put('/stats/{stat}', [StatController::class, 'update'])->name('stats.update');
    Route::delete('/stats/{stat}', [StatController::class, 'destroy'])->name('stats.destroy');
});