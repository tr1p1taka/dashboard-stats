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

        $stat = Stat::create($validated);

        if ($request->expectsJson()) {
            return response()->json($stat, 201);
        }

        return redirect('/dashboard')->with('success', 'Statistique ajoutée ✅');
    }

    // Affiche le formulaire de modification
    public function edit(Stat $stat)
    {
        return view('stats.edit', ['stat' => $stat]);
    }

    // Enregistre les modifications (HTML ou JSON)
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

        if ($request->expectsJson()) {
            return response()->json($stat);
        }

        return redirect('/dashboard')->with('success', 'Statistique modifiée ✅');
    }

    // Supprime une statistique
    public function destroy(Request $request, Stat $stat)
    {
        $stat->delete();

        if ($request->expectsJson()) {
            return response()->json(['deleted' => true]);
        }

        return redirect('/dashboard')->with('success', 'Statistique supprimée 🗑️');
    }

    // Renvoie les statistiques en JSON pour le dashboard
    public function data()
    {
        return response()->json(Stat::all(['id', 'label', 'value']));
    }
}