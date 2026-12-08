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

// Affiche le formulaire
Route::get('/stats/create', function () {
    return view('stats.create');
});

// Reçoit les données du formulaire
Route::post('/stats', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'label' => 'required|string|max:255',
        'value' => 'required|integer|min:0',
    ]);

    Stat::create($validated);

    return redirect('/dashboard');
});