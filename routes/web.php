<?php

use App\Models\Stat;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $stats = Stat::all();

    return view('dashboard', ['stats' => $stats]);
});