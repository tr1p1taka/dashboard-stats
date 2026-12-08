<?php

use App\Http\Controllers\StatController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [StatController::class, 'index']);

Route::resource('stats', StatController::class)->except(['index', 'show']);