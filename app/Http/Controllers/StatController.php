<?php

namespace App\Http\Controllers;

use App\Models\Stat;
use Illuminate\Http\Request;

class StatController extends Controller
{
    // Affiche le dashboard
    public function index()
    {
        $stats = Stat::all();

        return view('dashboard', ['stats' => $stats]);
    }

    // Affiche le formulaire d'ajout
    public function create()
    {
        return view('stats.create');
    }

    // Enregistre une nouvelle statistique
    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'value' => 'required|integer|min:0',
        ], [], [
            'label' => 'libellé',
            'value' => 'valeur',
        ]);

        Stat::create($validated);

        return redirect('/dashboard')->with('success', 'Statistique ajoutée ✅');
    }

    // Affiche le formulaire de modification
    public function edit(Stat $stat)
    {
        return view('stats.edit', ['stat' => $stat]);
    }

    // Enregistre les modifications
    public function update(Request $request, Stat $stat)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'value' => 'required|integer|min:0',
        ], [], [
            'label' => 'libellé',
            'value' => 'valeur',
        ]);

        $stat->update($validated);

        return redirect('/dashboard')->with('success', 'Statistique modifiée ✅');
    }

    // Supprime une statistique
    public function destroy(Stat $stat)
    {
        $stat->delete();

        return redirect('/dashboard')->with('success', 'Statistique supprimée 🗑️');
    }
}