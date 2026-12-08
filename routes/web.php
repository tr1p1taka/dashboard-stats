<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $stats = [
        ['label' => 'Visiteurs', 'value' => 1280],
        ['label' => 'Inscriptions', 'value' => 342],
        ['label' => 'Commandes', 'value' => 87],
    ];

    return view('dashboard', ['stats' => $stats]);
});